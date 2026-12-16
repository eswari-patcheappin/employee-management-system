@extends('layouts.app')

@section('title', 'Audit History')

@section('content')

<link rel="stylesheet" href="{{ asset('css/audit-logs.css') }}">

<div class="audit-page">
    <div class="audit-heading">
        <div>
            <span class="audit-eyebrow">CONTROL & ACCOUNTABILITY</span>
            <h1>Audit History</h1>
            <p>Changes to employee records, account access, and leave decisions.</p>
        </div>
    </div>

    <form class="audit-filters" action="{{ route('audit-logs.index') }}" method="GET">
        <label for="category">Activity</label>
        <select id="category" name="category">
            <option value="">All activity</option>
            @foreach($categories as $value => $label)
                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <label for="from">From</label>
        <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">

        <label for="to">To</label>
        <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">

        <button type="submit">Filter</button>
        <a href="{{ route('audit-logs.index') }}">Reset</a>
    </form>

    <div class="audit-table-wrap">
        <table class="audit-table">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Actor</th>
                    <th>Event</th>
                    <th>Employee</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $auditLog)
                    <tr>
                        <td>
                            <strong>{{ $auditLog->created_at->format('d M Y') }}</strong>
                            <small>{{ $auditLog->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>{{ $auditLog->actor?->name ?? 'Former account' }}</td>
                        <td>
                            <span class="audit-event audit-event-{{ str($auditLog->event)->before('.')->slug() }}">
                                {{ str($auditLog->event)->replace('.', ' · ')->replace('_', ' ')->title() }}
                            </span>
                        </td>
                        <td>
                            @if($auditLog->employee)
                                <strong>{{ $auditLog->employee->name }}</strong>
                            @elseif(str_starts_with($auditLog->event, 'employee.'))
                                <span class="audit-muted">Employee record removed</span>
                            @else
                                <span class="audit-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <button class="audit-view-button" type="button" aria-label="View audit details" aria-haspopup="dialog" aria-controls="audit-details-{{ $auditLog->id }}" onclick="document.getElementById('audit-details-{{ $auditLog->id }}').showModal()">
                                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                            <dialog class="audit-details-dialog" id="audit-details-{{ $auditLog->id }}" aria-labelledby="audit-details-title-{{ $auditLog->id }}">
                                <div class="audit-details-heading">
                                    <h2 id="audit-details-title-{{ $auditLog->id }}">Activity details</h2>
                                    <button class="audit-details-close" type="button" aria-label="Close details" onclick="this.closest('dialog').close()">&times;</button>
                                </div>
                                <div class="audit-details-content">
                            <p>{{ $auditLog->summary }}</p>
                            @if($auditLog->changes)
                                <dl>
                                    @foreach($auditLog->changes as $field => $change)
                                        <div>
                                            <dt>{{ str($field)->replace('_', ' ')->title() }}</dt>
                                            <dd>
                                                <span>{{ $change['from'] ?? '—' }}</span>
                                                <span aria-hidden="true">&rarr;</span>
                                                <strong>{{ $change['to'] ?? '—' }}</strong>
                                            </dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif
                                </div>
                            </dialog>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="audit-empty" colspan="5">No audit activity matches these filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($auditLogs->total() > 0)
        <div class="audit-pagination">
            <form class="audit-page-size-form" action="{{ route('audit-logs.index') }}" method="GET">
                <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}">
                <input type="hidden" name="from" value="{{ $filters['from'] ?? '' }}">
                <input type="hidden" name="to" value="{{ $filters['to'] ?? '' }}">
                <label for="audit-per-page">Show</label>
                <input id="audit-per-page" name="per_page" type="number"
                       min="1" max="{{ $auditLogs->total() }}" value="{{ $perPage }}"
                       inputmode="numeric" required onchange="this.form.submit()">
                <span>of <strong>{{ $auditLogs->total() }}</strong> activities</span>
            </form>

            <nav class="audit-page-buttons" aria-label="Audit history pagination">
                @if($auditLogs->onFirstPage())
                    <span class="audit-page-button is-disabled" aria-disabled="true" aria-label="Previous page">&lsaquo;</span>
                @else
                    <a href="{{ $auditLogs->previousPageUrl() }}" class="audit-page-button" rel="prev" aria-label="Previous page">&lsaquo;</a>
                @endif

                @for($page = max(1, $auditLogs->currentPage() - 2); $page <= min($auditLogs->lastPage(), $auditLogs->currentPage() + 2); $page++)
                    <a href="{{ $auditLogs->url($page) }}"
                       class="audit-page-button {{ $page === $auditLogs->currentPage() ? 'is-current' : '' }}"
                       @if($page === $auditLogs->currentPage()) aria-current="page" @endif>
                        {{ $page }}
                    </a>
                @endfor

                @if($auditLogs->hasMorePages())
                    <a href="{{ $auditLogs->nextPageUrl() }}" class="audit-page-button" rel="next" aria-label="Next page">&rsaquo;</a>
                @else
                    <span class="audit-page-button is-disabled" aria-disabled="true" aria-label="Next page">&rsaquo;</span>
                @endif
            </nav>
        </div>
    @endif
</div>

@endsection
