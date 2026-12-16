<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CompanyHoliday;
use App\Models\Department;
use App\Models\Employee;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AttendanceController extends Controller
{
    public function clockIn(Request $request): RedirectResponse
    {
        $employee = $this->employeeFor($request);
        $now = now();
        $workDate = $now->toDateString();

        try {
            $employee->attendances()->create([
                'work_date' => $workDate,
                'check_in_at' => $now,
                'status' => $now->format('H:i') > config('attendance.shift_start')
                    ? 'late'
                    : 'present',
            ]);
        } catch (Throwable $exception) {
            if (Attendance::query()
                ->whereBelongsTo($employee)
                ->whereDate('work_date', $workDate)
                ->exists()) {
                throw ValidationException::withMessages([
                    'attendance' => 'You have already clocked in today.',
                ]);
            }

            throw $exception;
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Clock-in recorded at '.$now->format('H:i').'.');
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $employee = $this->employeeFor($request);

        $attendance = DB::transaction(function () use ($employee) {
            $attendance = Attendance::query()
                ->whereBelongsTo($employee)
                ->whereDate('work_date', today())
                ->lockForUpdate()
                ->first();

            if (! $attendance || ! $attendance->check_in_at) {
                throw ValidationException::withMessages([
                    'attendance' => 'Clock in before you clock out.',
                ]);
            }

            if ($attendance->check_out_at) {
                throw ValidationException::withMessages([
                    'attendance' => 'You have already clocked out today.',
                ]);
            }

            $attendance->update(['check_out_at' => now()]);

            return $attendance;
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Clock-out recorded at '.$attendance->check_out_at->format('H:i').'.');
    }

    public function mine(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $employee = $this->employeeFor($request);
        $month = CarbonImmutable::createFromFormat(
            '!Y-m-d',
            ($validated['month'] ?? now()->format('Y-m')).'-01'
        );

        return view('attendance.mine', [
            'employee' => $employee,
            'month' => $month,
            'attendances' => $employee->attendances()
                ->whereDate('work_date', '>=', $month->toDateString())
                ->whereDate('work_date', '<=', $month->endOfMonth()->toDateString())
                ->latest('work_date')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $month = CarbonImmutable::createFromFormat(
            '!Y-m-d',
            ($validated['month'] ?? now()->format('Y-m')).'-01'
        );
        $monthEnd = $month->endOfMonth();
        $today = CarbonImmutable::today();
        $reportEnd = $monthEnd->greaterThan($today) ? $today : $monthEnd;

        if (
            $reportEnd->isSameDay($today)
            && now()->format('H:i') < config('attendance.shift_end')
        ) {
            $reportEnd = $reportEnd->subDay();
        }

        $employees = Employee::query()
            ->with([
                'department',
                'leaveRequests' => fn ($query) => $query
                    ->where('status', 'approved')
                    ->whereDate('start_date', '<=', $reportEnd->toDateString())
                    ->whereDate('end_date', '>=', $month->toDateString()),
            ])
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        $attendanceByEmployee = Attendance::query()
            ->whereDate('work_date', '>=', $month->toDateString())
            ->whereDate('work_date', '<=', $monthEnd->toDateString())
            ->get()
            ->groupBy('employee_id');
        $companyHolidayDates = CompanyHoliday::query()
            ->whereDate('date', '>=', $month->toDateString())
            ->whereDate('date', '<=', $reportEnd->toDateString())
            ->pluck('date')
            ->map(fn ($date) => CarbonImmutable::parse($date)->toDateString())
            ->flip();

        $rows = $employees->map(function (Employee $employee) use (
            $attendanceByEmployee,
            $companyHolidayDates,
            $month,
            $reportEnd
        ): array {
            $records = $attendanceByEmployee->get($employee->id, collect());
            $recordByDate = $records->keyBy(fn (Attendance $record) => $record->work_date->toDateString());
            $workStart = CarbonImmutable::parse($employee->joining_date)->greaterThan($month)
                ? CarbonImmutable::parse($employee->joining_date)->startOfDay()
                : $month;
            $approvedLeaveDates = $employee->leaveRequests
                ->flatMap(function ($leave) use ($month, $reportEnd): array {
                    $leaveStart = CarbonImmutable::parse($leave->start_date);
                    $leaveEnd = CarbonImmutable::parse($leave->end_date);
                    $start = $leaveStart->greaterThan($month) ? $leaveStart : $month;
                    $end = $leaveEnd->lessThan($reportEnd) ? $leaveEnd : $reportEnd;
                    $dates = [];

                    for ($date = $start; $date->lessThanOrEqualTo($end); $date = $date->addDay()) {
                        $dates[] = $date->toDateString();
                    }

                    return $dates;
                })
                ->flip();

            $absentDays = 0;
            for ($date = $workStart; $date->lessThanOrEqualTo($reportEnd); $date = $date->addDay()) {
                if (
                    ! $date->isWeekday()
                    || $approvedLeaveDates->has($date->toDateString())
                    || $companyHolidayDates->has($date->toDateString())
                ) {
                    continue;
                }

                if (! $recordByDate->has($date->toDateString())) {
                    $absentDays++;
                }
            }

            return [
                'employee' => $employee,
                'present_days' => $records->count(),
                'late_days' => $records->where('status', 'late')->count(),
                'absent_days' => $absentDays,
                'leave_days' => count($approvedLeaveDates),
                'worked_hours' => round($records->sum(
                    fn (Attendance $record) => $record->workedMinutes()
                ) / 60, 1),
            ];
        });

        $rows = $rows->when(
            $validated['department_id'] ?? null,
            fn ($filteredRows, $departmentId) => $filteredRows
                ->filter(fn (array $row) => $row['employee']->department_id === (int) $departmentId)
                ->values()
        );

        $totalPresentDays = $rows->sum('present_days');
        $totalLateDays = $rows->sum('late_days');
        $totalAbsentDays = $rows->sum('absent_days');
        $totalWorkedHours = round($rows->sum('worked_hours'), 1);
        $perPage = min((int) ($validated['per_page'] ?? 10), max($rows->count(), 1));
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginatedRows = new LengthAwarePaginator(
            $rows->forPage($currentPage, $perPage)->values(),
            $rows->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('attendance.index', [
            'rows' => $paginatedRows,
            'departments' => Department::query()->orderBy('name')->get(),
            'month' => $month,
            'reportEnd' => $reportEnd,
            'totalPresentDays' => $totalPresentDays,
            'totalLateDays' => $totalLateDays,
            'totalAbsentDays' => $totalAbsentDays,
            'totalWorkedHours' => $totalWorkedHours,
            'totalEmployees' => $rows->count(),
            'perPage' => $perPage,
        ]);
    }

    private function employeeFor(Request $request): Employee
    {
        $employee = $request->user()->employee;
        abort_if(! $employee, 404, 'Employee profile not found.');
        abort_unless($employee->status === 'Active', 403, 'Inactive employees cannot record attendance.');

        return $employee;
    }
}
