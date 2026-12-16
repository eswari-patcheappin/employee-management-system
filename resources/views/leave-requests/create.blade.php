@extends('layouts.app')

@section('title', 'Request Leave')

@section('content')

<link rel="stylesheet" href="{{ asset('css/leave-requests.css') }}">

<div class="leave-page leave-form-page">
    <a class="leave-back-link" href="{{ route('leave-requests.index') }}">Back to My Leave</a>
    <div class="leave-heading">
        <div>
            <h1>Request Leave</h1>
            <p>Submit your time-off dates for review.</p>
        </div>
    </div>

    <section class="leave-balance-section" aria-labelledby="leave-balance-heading">
        <div class="leave-balance-heading">
            <div>
                <h2 id="leave-balance-heading">{{ $balanceYear }} Available Leave</h2>
                <p>Weekends and company holidays do not use leave days.</p>
            </div>
        </div>
        <div class="leave-balance-grid">
            @foreach($balances as $balance)
                <article class="leave-balance-item">
                    <div>
                        <span>{{ $balance['label'] }}</span>
                        <small>{{ $balance['approved'] }} used · {{ $balance['pending'] }} pending</small>
                    </div>
                    <strong>{{ $balance['remaining'] }}<small> / {{ $balance['allowance'] }} days</small></strong>
                </article>
            @endforeach
        </div>
    </section>

    @if($upcomingHolidays->isNotEmpty())
        <section class="leave-holidays-preview" aria-labelledby="upcoming-holidays-heading">
            <h2 id="upcoming-holidays-heading">Upcoming Company Holidays</h2>
            <ul>
                @foreach($upcomingHolidays as $holiday)
                    <li>
                        <strong>{{ $holiday->name }}</strong>
                        <span>{{ $holiday->date->format('D, d M Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if($errors->any())
        <div class="leave-alert leave-alert-error" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="leave-form" action="{{ route('leave-requests.store') }}" method="POST">
        @csrf

        <label for="type">Leave type</label>
        <select id="type" name="type" required>
            <option value="">Select a type</option>
            @foreach($balances as $value => $balance)
                <option value="{{ $value }}"
                    @selected(old('type') === $value)
                    @disabled($balance['remaining'] <= 0)>
                    {{ $balance['label'] }} ({{ $balance['remaining'] }} days available)
                </option>
            @endforeach
        </select>

        <div class="leave-date-grid">
            <div>
                <label for="start_date">First day</label>
                <input id="start_date" name="start_date" type="date"
                       min="{{ now()->toDateString() }}" value="{{ old('start_date') }}" required>
            </div>
            <div>
                <label for="end_date">Last day</label>
                <input id="end_date" name="end_date" type="date"
                       min="{{ now()->toDateString() }}" value="{{ old('end_date') }}" required>
            </div>
        </div>

        <label for="reason">Reason</label>
        <textarea id="reason" name="reason" rows="5" maxlength="2000"
                  placeholder="Add context for the reviewer" required>{{ old('reason') }}</textarea>

        <div class="leave-form-actions">
            <a class="leave-secondary-button" href="{{ route('leave-requests.index') }}">Cancel</a>
            <button class="leave-primary-button" type="submit">Submit Request</button>
        </div>
    </form>
</div>

@endsection