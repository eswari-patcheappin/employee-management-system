@extends('layouts.app')

@section('title', 'Company Holidays')

@section('content')

<link rel="stylesheet" href="{{ asset('css/company-holidays.css') }}">

<div class="company-holidays-page">
    <div class="company-holidays-heading">
        <div>
            <span class="holiday-eyebrow">CALENDAR</span>
            <h1>Company Holidays</h1>
            <p>Manage office closure dates used by leave balances and attendance reports.</p>
        </div>
        <a class="holiday-primary-button" href="{{ route('company-holidays.create') }}">Add Holiday</a>
    </div>

    <div class="holiday-table-wrap">
        <table class="holiday-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Holiday</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($holidays as $holiday)
                    <tr>
                        <td>{{ $holiday->date->format('D, d M Y') }}</td>
                        <td><strong>{{ $holiday->name }}</strong></td>
                        <td>{{ $holiday->description ?: '—' }}</td>
                        <td class="holiday-actions">
                            <a href="{{ route('company-holidays.edit', $holiday) }}">Edit</a>
                            <form action="{{ route('company-holidays.destroy', $holiday) }}"
                                  method="POST"
                                  onsubmit="return confirm('Remove this company holiday?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="holiday-empty" colspan="4">No company holidays have been added.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="leave-pagination">{{ $holidays->links() }}</div>
</div>

@endsection