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
                            <a class="holiday-action-button holiday-edit-action"
                               href="{{ route('company-holidays.edit', $holiday) }}"
                               title="Edit {{ $holiday->name }}" aria-label="Edit {{ $holiday->name }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m14 5 5 5M4 20l5-1L21 7a2 2 0 0 0-5-5L4 14l-1 6Z" />
                                </svg>
                            </a>
                            <form action="{{ route('company-holidays.destroy', $holiday) }}"
                                  method="POST"
                                  onsubmit="return confirm('Remove this company holiday?')">
                                @csrf
                                @method('DELETE')
                                <button class="holiday-action-button holiday-delete-action" type="submit"
                                        title="Remove {{ $holiday->name }}" aria-label="Remove {{ $holiday->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7" />
                                    </svg>
                                </button>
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

    @if($holidays->total() > 0)
        <div class="holiday-pagination">
            <form class="holiday-page-size-form" action="{{ route('company-holidays.index') }}" method="GET">
                <label for="holiday-per-page">Show</label>
                <input id="holiday-per-page" name="per_page" type="number"
                       min="1" max="{{ $holidays->total() }}" value="{{ $perPage }}"
                       inputmode="numeric" required onchange="this.form.submit()">
                <span>of <strong>{{ $holidays->total() }}</strong> holidays</span>
            </form>

            <nav class="holiday-page-buttons" aria-label="Company holiday pagination">
                @if($holidays->onFirstPage())
                    <span class="holiday-page-button is-disabled" aria-disabled="true" aria-label="Previous page">&lsaquo;</span>
                @else
                    <a href="{{ $holidays->previousPageUrl() }}" class="holiday-page-button" rel="prev" aria-label="Previous page">&lsaquo;</a>
                @endif

                @for($page = max(1, $holidays->currentPage() - 2); $page <= min($holidays->lastPage(), $holidays->currentPage() + 2); $page++)
                    <a href="{{ $holidays->url($page) }}"
                       class="holiday-page-button {{ $page === $holidays->currentPage() ? 'is-current' : '' }}"
                       @if($page === $holidays->currentPage()) aria-current="page" @endif>
                        {{ $page }}
                    </a>
                @endfor

                @if($holidays->hasMorePages())
                    <a href="{{ $holidays->nextPageUrl() }}" class="holiday-page-button" rel="next" aria-label="Next page">&rsaquo;</a>
                @else
                    <span class="holiday-page-button is-disabled" aria-disabled="true" aria-label="Next page">&rsaquo;</span>
                @endif
            </nav>
        </div>
    @endif
</div>

@endsection
