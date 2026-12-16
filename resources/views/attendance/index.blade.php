@extends('layouts.app')

@section('title', 'Attendance')

@section('content')

<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">

<div class="attendance-page">
    <div class="attendance-page-heading">
        <div>
            <span class="attendance-eyebrow">WORKFORCE OPERATIONS</span>
            <h1>Attendance</h1>
            <p class="attendance-report-period">{{ $month->format('F Y') }}</p>
            <p>Monthly attendance across active employees. Absences include completed weekdays after each joining date, excluding approved leave.</p>
        </div>
        <form class="attendance-month-filter" action="{{ route('attendance.index') }}" method="GET">
            <label for="month">Report month</label>
            <input id="month" name="month" type="month" value="{{ $month->format('Y-m') }}">
            <button type="submit" aria-label="Apply report month">View</button>
        </form>
    </div>

    <div class="attendance-summary-grid">
        <article class="attendance-summary">
            <span>Present days</span>
            <strong>{{ number_format($totalPresentDays) }}</strong>
        </article>
        <article class="attendance-summary attendance-summary-late">
            <span>Late arrivals</span>
            <strong>{{ number_format($totalLateDays) }}</strong>
        </article>
        <article class="attendance-summary attendance-summary-absent">
            <span>Absent weekdays</span>
            <strong>{{ number_format($totalAbsentDays) }}</strong>
        </article>
        <article class="attendance-summary attendance-summary-neutral">
            <span>Through</span>
            <strong>{{ $reportEnd->format('d M') }}</strong>
        </article>
        <article class="attendance-summary attendance-summary-hours">
            <span>Recorded hours</span>
            <strong>{{ number_format($totalWorkedHours, 1) }}</strong>
        </article>
    </div>

    <div class="attendance-table-wrap">
        <table class="attendance-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Present</th>
                    <th>Late</th>
                    <th>Absent</th>
                    <th>Approved leave</th>
                    <th>Hours</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr data-employee-id="{{ $row['employee']->id }}"
                        data-absent-days="{{ $row['absent_days'] }}">
                        <td>
                            <strong>{{ $row['employee']->name }}</strong>
                            <small>{{ $row['employee']->designation }}</small>
                        </td>
                        <td>{{ $row['employee']->department->name }}</td>
                        <td>{{ $row['present_days'] }}</td>
                        <td>
                            <span class="attendance-count attendance-count-late">
                                {{ $row['late_days'] }}
                            </span>
                        </td>
                        <td>
                            <span class="attendance-count attendance-count-absent">
                                {{ $row['absent_days'] }}
                            </span>
                        </td>
                        <td>{{ $row['leave_days'] }}</td>
                        <td>{{ number_format($row['worked_hours'], 1) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="attendance-empty" colspan="7">No active employee records.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection