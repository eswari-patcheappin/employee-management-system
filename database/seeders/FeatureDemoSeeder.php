<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\CompanyHoliday;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::query()
            ->where('status', 'Active')
            ->whereNotNull('user_id')
            ->orderBy('id')
            ->limit(6)
            ->get();

        if ($employees->isEmpty()) {
            $this->command?->warn('No linked active employees found. Run EmployeeDataSeeder first.');

            return;
        }

        DB::transaction(function () use ($employees): void {
            $holidayDates = $this->seedHolidays();
            $actor = User::query()->where('role', 'admin')->orderBy('id')->first();

            foreach ($employees as $employee) {
                $this->seedAttendance($employee, $holidayDates);
            }

            foreach ($employees->take(3)->values() as $index => $employee) {
                $this->seedLeaveExample($employee, $actor, $index, $holidayDates);
            }
        });

        $this->command?->info('Feature demo records seeded without overwriting existing records.');
    }

    /**
     * @return array<string, true>
     */
    private function seedHolidays(): array
    {
        $dates = [
            CarbonImmutable::today()->addWeeks(2)->nextWeekday(),
            CarbonImmutable::today()->addWeeks(5)->nextWeekday(),
            CarbonImmutable::today()->addWeeks(8)->nextWeekday(),
        ];
        $holidayDates = [];

        foreach ($dates as $index => $date) {
            $dateString = $date->toDateString();
            $holiday = CompanyHoliday::query()->whereDate('date', $dateString)->first();

            if (! $holiday) {
                $holiday = CompanyHoliday::create([
                    'name' => 'Demo Company Holiday '.($index + 1),
                    'date' => $dateString,
                    'description' => 'Sample calendar closure for feature preview.',
                ]);
            }

            $holidayDates[$holiday->date->toDateString()] = true;
        }

        return $holidayDates;
    }

    /**
     * @param  array<string, true>  $holidayDates
     */
    private function seedAttendance(Employee $employee, array $holidayDates): void
    {
        $date = CarbonImmutable::today()->subDay();
        $addedDays = 0;
        $dayIndex = 0;

        while ($addedDays < 10 && $date->greaterThanOrEqualTo($employee->joining_date)) {
            $dateString = $date->toDateString();

            if ($date->isWeekday() && ! isset($holidayDates[$dateString])) {
                $exists = Attendance::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('work_date', $dateString)
                    ->exists();

                if (! $exists) {
                    $isLate = ($employee->id + $dayIndex) % 4 === 0;
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'work_date' => $dateString,
                        'check_in_at' => $date->setTime($isLate ? 9 : 8, $isLate ? 15 : 55),
                        'check_out_at' => $date->setTime(17, 0),
                        'status' => $isLate ? 'late' : 'present',
                    ]);
                }

                $addedDays++;
                $dayIndex++;
            }

            $date = $date->subDay();
        }
    }

    /**
     * @param  array<string, true>  $holidayDates
     */
    private function seedLeaveExample(
        Employee $employee,
        ?User $actor,
        int $index,
        array $holidayDates
    ): void {
        $statuses = ['approved', 'pending', 'rejected'];
        $types = ['annual', 'sick', 'personal'];
        $status = $statuses[$index];
        $type = $types[$index];
        $existingDemoRequest = $employee->leaveRequests()
            ->where('type', $type)
            ->where('reason', 'Demo sample leave request.')
            ->first();

        if ($existingDemoRequest) {
            $this->seedLeaveAudit($existingDemoRequest, $employee, $actor);

            return;
        }

        $startDate = $this->nextAvailableWeekday($employee, $holidayDates, $index + 10);
        $endDate = $type === 'annual'
            ? $this->nextAvailableWeekday($employee, $holidayDates, 0, $startDate)
            : $startDate;
        $existingRequest = $employee->leaveRequests()
            ->where('type', $type)
            ->whereDate('start_date', $startDate)
            ->whereDate('end_date', $endDate)
            ->first();

        $leaveRequest = $existingRequest ?? LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => $type,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Demo sample leave request.',
            'status' => $status,
            'reviewed_by' => $status === 'pending' ? null : $actor?->id,
            'reviewed_at' => $status === 'pending' ? null : now(),
            'review_note' => $status === 'pending' ? null : 'Demo sample decision.',
        ]);

        $this->seedLeaveAudit($leaveRequest, $employee, $actor);
    }

    /**
     * @param  array<string, true>  $holidayDates
     */
    private function nextAvailableWeekday(
        Employee $employee,
        array $holidayDates,
        int $daysAhead,
        ?string $afterDate = null
    ): string {
        $date = $afterDate
            ? CarbonImmutable::parse($afterDate)->addDay()
            : CarbonImmutable::today()->addDays($daysAhead);

        while (true) {
            $dateString = $date->toDateString();
            $hasConflictingLeave = $employee->leaveRequests()
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('start_date', '<=', $dateString)
                ->whereDate('end_date', '>=', $dateString)
                ->exists();

            if ($date->isWeekday() && ! isset($holidayDates[$dateString]) && ! $hasConflictingLeave) {
                return $dateString;
            }

            $date = $date->addDay();
        }
    }

    private function seedLeaveAudit(LeaveRequest $leaveRequest, Employee $employee, ?User $actor): void
    {
        $this->firstOrCreateAudit([
            'employee_id' => $employee->id,
            'subject_type' => $leaveRequest->getMorphClass(),
            'subject_id' => $leaveRequest->id,
            'event' => 'leave.submitted',
            'summary' => 'Sample data: submitted leave request #'.$leaveRequest->id.'.',
        ], [
            'actor_id' => $employee->user_id,
            'changes' => [
                'type' => ['from' => null, 'to' => $leaveRequest->type],
                'status' => ['from' => null, 'to' => 'pending'],
            ],
            'created_at' => $leaveRequest->created_at,
        ]);

        if ($leaveRequest->status === 'pending') {
            return;
        }

        $this->firstOrCreateAudit([
            'employee_id' => $employee->id,
            'subject_type' => $leaveRequest->getMorphClass(),
            'subject_id' => $leaveRequest->id,
            'event' => 'leave.'.$leaveRequest->status,
            'summary' => 'Sample data: '.$leaveRequest->status.' leave request #'.$leaveRequest->id.'.',
        ], [
            'actor_id' => $actor?->id,
            'changes' => [
                'status' => ['from' => 'pending', 'to' => $leaveRequest->status],
            ],
            'created_at' => $leaveRequest->reviewed_at ?? now(),
        ]);
    }

    private function firstOrCreateAudit(array $identity, array $values): AuditLog
    {
        return AuditLog::query()->firstOrCreate($identity, $values);
    }
}
