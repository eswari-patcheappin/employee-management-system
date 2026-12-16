@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')

<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">

<div class="attendance-page">
    <div class="attendance-page-heading">
        <div>
            <span class="attendance-eyebrow">PERSONAL RECORD</span>
            <h1>My Attendance</h1>
            <p>{{ $employee->name }} · {{ $month->format('F Y') }}</p>
        </div>
        <form class="attendance-month-filter" action="{{ route('attendance.mine') }}" method="GET">
            <label for="month">Month</label>
            <input id="month" name="month" type="month" value="{{ $month->format('Y-m') }}">
            <button type="submit">View</button>
        </form>
    </div>

    <div class="attendance-table-wrap">
        <table class="attendance-table attendance-own-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check in</th>
                    <th>Check out</th>
                    <th>Status</th>
                    <th>Hours</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->work_date->format('D, d M Y') }}</td>
                        <td>{{ $attendance->check_in_at?->format('H:i') ?? '—' }}</td>
                        <td>{{ $attendance->check_out_at?->format('H:i') ?? 'In progress' }}</td>
                        <td>
                            <span class="attendance-status attendance-status-{{ $attendance->status }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        <td>{{ number_format($attendance->workedMinutes() / 60, 1) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="attendance-empty" colspan="5">No attendance records for this month.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="leave-pagination">{{ $attendances->links() }}</div>
</div>

@endsection
