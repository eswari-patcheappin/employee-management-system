<?php

namespace App\Http\Controllers;

use App\Models\CompanyHoliday;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\AuditLogger;
use App\Services\LeaveBalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function __construct(
        private LeaveBalanceService $leaveBalances,
        private AuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'per_page' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $query = LeaveRequest::query()
            ->with(['employee.department', 'reviewer'])
            ->latest();

        if ($request->user()->role === 'employee') {
            $employee = $this->employeeFor($request);
            $query->whereBelongsTo($employee);
        }

        $employee = $request->user()->employee;
        $canRequest = in_array($request->user()->role, ['employee', 'hr'], true)
            && $employee !== null;
        $totalLeaveRequests = $query->count();
        $perPage = min((int) ($validated['per_page'] ?? 10), max($totalLeaveRequests, 1));

        return view('leave-requests.index', [
            'leaveRequests' => $query->paginate($perPage)->withQueryString(),
            'perPage' => $perPage,
            'canReview' => in_array($request->user()->role, ['admin', 'hr'], true),
            'canRequest' => $canRequest,
            'balances' => $canRequest
                ? $this->leaveBalances->summary($employee, now()->year)
                : null,
            'balanceYear' => now()->year,
        ]);
    }

    public function create(Request $request): View
    {
        $employee = $this->employeeFor($request);

        return view('leave-requests.create', [
            'balances' => $this->leaveBalances->summary($employee, now()->year),
            'balanceYear' => now()->year,
            'upcomingHolidays' => CompanyHoliday::query()
                ->whereDate('date', '>=', today())
                ->orderBy('date')
                ->limit(12)
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = $this->employeeFor($request);
        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(config('leave.types', [])))],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $employee, $validated): void {
            $lockedEmployee = Employee::query()
                ->lockForUpdate()
                ->findOrFail($employee->id);

            $overlapsExistingLeave = $lockedEmployee->leaveRequests()
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('start_date', '<=', $validated['end_date'])
                ->whereDate('end_date', '>=', $validated['start_date'])
                ->exists();

            if ($overlapsExistingLeave) {
                throw ValidationException::withMessages([
                    'start_date' => 'These dates overlap a pending or approved leave request.',
                ]);
            }

            $requestedDaysByYear = $this->leaveBalances->requestedDaysByYear(
                $validated['start_date'],
                $validated['end_date']
            );

            if (array_sum($requestedDaysByYear) === 0) {
                throw ValidationException::withMessages([
                    'start_date' => 'Choose at least one weekday that is not a company holiday.',
                ]);
            }

            foreach ($requestedDaysByYear as $year => $requestedDays) {
                $balance = $this->leaveBalances->balanceFor(
                    $lockedEmployee,
                    $validated['type'],
                    $year
                );

                if ($requestedDays > $balance['remaining']) {
                    throw ValidationException::withMessages([
                        'leave_balance' => sprintf(
                            'This request exceeds your %s balance for %d. %d day(s) remain.',
                            strtolower($balance['label']),
                            $year,
                            $balance['remaining']
                        ),
                    ]);
                }
            }

            $leaveRequest = $lockedEmployee->leaveRequests()->create($validated);

            $this->auditLogger->record(
                $request->user(),
                'leave.submitted',
                'Submitted '.$validated['type'].' leave request #'.$leaveRequest->id,
                $lockedEmployee,
                $leaveRequest,
                [
                    'type' => ['from' => null, 'to' => $validated['type']],
                    'start_date' => ['from' => null, 'to' => $validated['start_date']],
                    'end_date' => ['from' => null, 'to' => $validated['end_date']],
                    'status' => ['from' => null, 'to' => 'pending'],
                ]
            );
        });

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Leave request submitted for review.');
    }

    public function review(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $leaveRequest, $validated): void {
            $lockedRequest = LeaveRequest::query()
                ->lockForUpdate()
                ->findOrFail($leaveRequest->id);

            abort_unless($lockedRequest->status === 'pending', 409);
            abort_unless(
                $lockedRequest->employee->user_id !== $request->user()->id,
                403
            );

            if ($validated['status'] === 'approved') {
                $employee = Employee::query()
                    ->lockForUpdate()
                    ->findOrFail($lockedRequest->employee_id);
                $requestedDaysByYear = $this->leaveBalances->requestedDaysByYear(
                    $lockedRequest->start_date->toDateString(),
                    $lockedRequest->end_date->toDateString()
                );

                foreach ($requestedDaysByYear as $year => $requestedDays) {
                    $balance = $this->leaveBalances->balanceFor(
                        $employee,
                        $lockedRequest->type,
                        $year,
                        $lockedRequest->id
                    );

                    if ($requestedDays > $balance['remaining']) {
                        throw ValidationException::withMessages([
                            'leave_balance' => 'This request now exceeds the employee leave balance.',
                        ]);
                    }
                }
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_note' => $validated['review_note'] ?? null,
            ]);

            $this->auditLogger->record(
                $request->user(),
                'leave.'.$validated['status'],
                ucfirst($validated['status']).' leave request #'.$lockedRequest->id,
                $lockedRequest->employee,
                $lockedRequest,
                [
                    'status' => [
                        'from' => 'pending',
                        'to' => $validated['status'],
                    ],
                ]
            );
        });

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Leave request '.$validated['status'].'.');
    }

    public function destroy(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $employee = $this->employeeFor($request);

        DB::transaction(function () use ($request, $employee, $leaveRequest): void {
            $lockedRequest = LeaveRequest::query()
                ->lockForUpdate()
                ->findOrFail($leaveRequest->id);
            abort_unless($lockedRequest->employee_id === $employee->id, 404);
            abort_unless($lockedRequest->status === 'pending', 409);

            $this->auditLogger->record(
                $request->user(),
                'leave.cancelled',
                'Cancelled leave request #'.$lockedRequest->id,
                $employee,
                $lockedRequest,
                ['status' => ['from' => 'pending', 'to' => 'cancelled']]
            );

            $lockedRequest->delete();
        });

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Pending leave request cancelled.');
    }

    private function employeeFor(Request $request): Employee
    {
        $employee = $request->user()->employee;
        abort_if(! $employee, 404, 'Employee profile not found.');

        return $employee;
    }
}
