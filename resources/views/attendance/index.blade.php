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
        </div>
        <form class="attendance-month-filter" action="{{ route('attendance.index') }}" method="GET">
            <div class="attendance-filter-field">
                <label for="month">Report month</label>
                <input id="month" name="month" type="month" value="{{ $month->format('Y-m') }}">
            </div>
            <div class="attendance-filter-field">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id">
                    <option value="">All departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" aria-label="Apply attendance filters">Filter</button>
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

    @if($totalEmployees > 0)
        <div class="attendance-pagination">
            <div class="attendance-pagination-summary">
                <form class="attendance-page-size-form" action="{{ route('attendance.index') }}" method="GET">
                    <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                    <input type="hidden" name="department_id" value="{{ request('department_id') }}">
                    <label for="attendance-per-page">Show</label>
                    <input id="attendance-per-page" name="per_page" type="number"
                           min="1" max="{{ $totalEmployees }}" value="{{ $perPage }}"
                           inputmode="numeric" required onchange="this.form.submit()">
                    <span>of <strong>{{ $totalEmployees }}</strong> employees</span>
                </form>
            </div>

            <nav class="attendance-page-buttons" aria-label="Attendance pagination">
                @if($rows->onFirstPage())
                    <span class="attendance-page-button is-disabled" aria-disabled="true" aria-label="Previous page">&lsaquo;</span>
                @else
                    <a href="{{ $rows->previousPageUrl() }}" class="attendance-page-button" rel="prev" aria-label="Previous page">&lsaquo;</a>
                @endif

                @for($page = max(1, $rows->currentPage() - 2); $page <= min($rows->lastPage(), $rows->currentPage() + 2); $page++)
                    <a href="{{ $rows->url($page) }}"
                       class="attendance-page-button {{ $page === $rows->currentPage() ? 'is-current' : '' }}"
                       @if($page === $rows->currentPage()) aria-current="page" @endif>
                        {{ $page }}
                    </a>
                @endfor

                @if($rows->hasMorePages())
                    <a href="{{ $rows->nextPageUrl() }}" class="attendance-page-button" rel="next" aria-label="Next page">&rsaquo;</a>
                @else
                    <span class="attendance-page-button is-disabled" aria-disabled="true" aria-label="Next page">&rsaquo;</span>
                @endif
            </nav>
        </div>
    @endif
</div>

@endsection
