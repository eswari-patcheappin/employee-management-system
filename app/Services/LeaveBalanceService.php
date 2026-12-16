<?php

namespace App\Services;

use App\Models\CompanyHoliday;
use App\Models\Employee;
use Carbon\CarbonImmutable;

class LeaveBalanceService
{
    /**
     * @return array<string, array{label: string, allowance: int, approved: int, pending: int, remaining: int}>
     */
    public function summary(Employee $employee, int $year): array
    {
        $balances = [];

        foreach (config('leave.types', []) as $type => $policy) {
            $balances[$type] = $this->balanceFor($employee, $type, $year);
            $balances[$type]['label'] = $policy['label'];
        }

        return $balances;
    }

    /**
     * @return array{label: string, allowance: int, approved: int, pending: int, remaining: int}
     */
    public function balanceFor(
        Employee $employee,
        string $type,
        int $year,
        ?int $excludingRequestId = null
    ): array {
        $yearStart = CarbonImmutable::create($year, 1, 1)->startOfDay();
        $yearEnd = $yearStart->endOfYear();
        $holidayDates = $this->holidayDates($yearStart, $yearEnd);
        $requests = $employee->leaveRequests()
            ->where('type', $type)
            ->whereIn('status', ['approved', 'pending'])
            ->whereDate('start_date', '<=', $yearEnd->toDateString())
            ->whereDate('end_date', '>=', $yearStart->toDateString())
            ->when($excludingRequestId, fn ($query) => $query->whereKeyNot($excludingRequestId))
            ->get(['id', 'status', 'start_date', 'end_date']);

        $approvedDays = 0;
        $pendingDays = 0;

        foreach ($requests as $request) {
            $start = CarbonImmutable::parse($request->start_date)->greaterThan($yearStart)
                ? CarbonImmutable::parse($request->start_date)
                : $yearStart;
            $end = CarbonImmutable::parse($request->end_date)->lessThan($yearEnd)
                ? CarbonImmutable::parse($request->end_date)
                : $yearEnd;
            $days = $this->countBusinessDays($start, $end, $holidayDates);

            if ($request->status === 'approved') {
                $approvedDays += $days;
            } else {
                $pendingDays += $days;
            }
        }

        $allowance = (int) config("leave.types.{$type}.days", 0);

        return [
            'label' => config("leave.types.{$type}.label", ucfirst($type)),
            'allowance' => $allowance,
            'approved' => $approvedDays,
            'pending' => $pendingDays,
            'remaining' => max(0, $allowance - $approvedDays - $pendingDays),
        ];
    }

    /**
     * @return array<int, int>
     */
    public function requestedDaysByYear(string $startDate, string $endDate): array
    {
        $requestStart = CarbonImmutable::parse($startDate)->startOfDay();
        $requestEnd = CarbonImmutable::parse($endDate)->startOfDay();
        $daysByYear = [];

        for ($year = $requestStart->year; $year <= $requestEnd->year; $year++) {
            $yearStart = CarbonImmutable::create($year, 1, 1)->startOfDay();
            $yearEnd = $yearStart->endOfYear();
            $start = $requestStart->greaterThan($yearStart) ? $requestStart : $yearStart;
            $end = $requestEnd->lessThan($yearEnd) ? $requestEnd : $yearEnd;
            $daysByYear[$year] = $this->countBusinessDays(
                $start,
                $end,
                $this->holidayDates($start, $end)
            );
        }

        return $daysByYear;
    }

    private function holidayDates(CarbonImmutable $start, CarbonImmutable $end): array
    {
        return CompanyHoliday::query()
            ->whereDate('date', '>=', $start->toDateString())
            ->whereDate('date', '<=', $end->toDateString())
            ->pluck('date')
            ->map(fn ($date) => CarbonImmutable::parse($date)->toDateString())
            ->all();
    }

    private function countBusinessDays(
        CarbonImmutable $start,
        CarbonImmutable $end,
        array $holidayDates
    ): int {
        $holidays = array_fill_keys($holidayDates, true);
        $days = 0;

        for ($date = $start; $date->lessThanOrEqualTo($end); $date = $date->addDay()) {
            if ($date->isWeekday() && ! isset($holidays[$date->toDateString()])) {
                $days++;
            }
        }

        return $days;
    }
}
