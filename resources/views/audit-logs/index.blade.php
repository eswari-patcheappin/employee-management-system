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
                    <th>Details</th>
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
                        <td class="audit-details">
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

    <div class="leave-pagination">{{ $auditLogs->links() }}</div>
</div>

@endsection
