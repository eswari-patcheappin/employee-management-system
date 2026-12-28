@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">

<div class="employee-dashboard">
    <section class="attendance-clock-panel" aria-labelledby="attendance-heading">
        <div class="attendance-clock-copy">
            <span class="attendance-eyebrow">TODAY'S ATTENDANCE</span>
            <h2 id="attendance-heading">
                @if (! $todayAttendance)
                    Ready to start your day?
                @elseif (! $todayAttendance->check_out_at)
                    You're clocked in
                @else
                    Workday complete
                @endif
            </h2>
            <p>
                {{ now()->format('l, d M Y') }}
                @if ($todayAttendance?->check_in_at)
                    <span>In {{ $todayAttendance->check_in_at->format('H:i') }}</span>
                @endif
                @if ($todayAttendance?->check_out_at)
                    <span>Out {{ $todayAttendance->check_out_at->format('H:i') }}</span>
                    <span>{{ number_format($todayAttendance->workedMinutes() / 60, 1) }} hours recorded</span>
                @endif
            </p>
            @if ($todayAttendance)
                <span class="attendance-status attendance-status-{{ $todayAttendance->status }}">
                    {{ ucfirst($todayAttendance->status) }}
                </span>
            @endif
        </div>

        <div class="attendance-clock-actions">
            <a class="attendance-history-link" href="{{ route('attendance.mine') }}">Attendance history</a>
            @if (! $todayAttendance)
                <form action="{{ route('attendance.clock-in') }}" method="POST">
                    @csrf
                    <button class="attendance-clock-button" type="submit">Clock In</button>
                </form>
            @elseif (! $todayAttendance->check_out_at)
                <form action="{{ route('attendance.clock-out') }}" method="POST">
                    @csrf
                    <button class="attendance-clock-button attendance-clock-out" type="submit">Clock Out</button>
                </form>
            @else
                <span class="attendance-complete-label">Today's time is recorded</span>
            @endif
        </div>

        @error('attendance')
            <p class="attendance-error" role="alert">{{ $message }}</p>
        @enderror
    </section>

    <section class="employee-welcome">
        <div>
            <span class="welcome-label">EMPLOYEE WORKSPACE</span>
            <h1>Welcome back, {{ $employee->name }}!</h1>
            <p>View your attendance and continue your workday.</p>
        </div>
        <div class="welcome-icon" aria-hidden="true">👋</div>
    </section>
</div>

<style>
.employee-dashboard {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.employee-welcome {
    background: linear-gradient(120deg, #4338ca, #6366f1);
    color: white;
    padding: 35px;
    border-radius: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.welcome-label {
    font-size: 12px;
    letter-spacing: 1.5px;
    font-weight: 700;
    opacity: .8;
}

.employee-welcome h1 {
    font-size: 28px;
    margin: 12px 0;
}

.employee-welcome p {
    margin: 0;
    opacity: .85;
}

.welcome-icon {
    font-size: 55px;
}

@media (max-width: 768px) {
    .employee-welcome {
        padding: 24px;
    }

    .employee-welcome h1 {
        font-size: 21px;
    }
}
</style>
@endsection
