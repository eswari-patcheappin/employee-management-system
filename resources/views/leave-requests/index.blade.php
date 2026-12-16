@extends('layouts.app')

@section('title', $canReview ? 'Leave Review' : 'My Leave')

@section('content')

<link rel="stylesheet" href="{{ asset('css/leave-requests.css') }}">

<div class="leave-page">
    @if($balances)
        <section class="leave-balance-section" aria-labelledby="leave-balance-heading">
            <div class="leave-balance-heading">
                <div>
                    <h2 id="leave-balance-heading">{{ $balanceYear }} Leave Balance</h2>
                    <p>Pending requests reserve days until they are reviewed.</p>
                </div>
            </div>
            <div class="leave-balance-grid">
                @foreach($balances as $balance)
                    <article class="leave-balance-item">
                        <div>
                            <span>{{ $balance['label'] }}</span>
                            <small>{{ $balance['approved'] }} used · {{ $balance['pending'] }} pending</small>
                        </div>
                        <strong>{{ $balance['remaining'] }}<small> / {{ $balance['allowance'] }} days available</small></strong>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <div class="leave-heading">
        <div>
            <h1>{{ $canReview ? 'Leave Requests' : 'My Leave Requests' }}</h1>
            <p>{{ $canReview ? 'Review employee time-off requests.' : 'Track and manage your time-off requests.' }}</p>
        </div>

        @if($canRequest)
            <a class="leave-primary-button" href="{{ route('leave-requests.create') }}">
                Request Leave
            </a>
        @endif
    </div>

    @if($errors->any())
        <div class="leave-alert leave-alert-error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="leave-table-wrap">
        <table class="leave-table">
            <thead>
                <tr>
                    @if($canReview)<th>Employee</th>@endif
                    <th>Type</th>
                    <th>Dates</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Review</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveRequests as $leaveRequest)
                    <tr>
                        @if($canReview)
                            <td>
                                <strong>{{ $leaveRequest->employee->name }}</strong>
                                <small>{{ $leaveRequest->employee->department->name ?? 'No department' }}</small>
                            </td>
                        @endif
                        <td>{{ ucfirst($leaveRequest->type) }}</td>
                        <td>
                            <strong>{{ $leaveRequest->start_date->format('d M Y') }}</strong>
                            <small>to {{ $leaveRequest->end_date->format('d M Y') }}</small>
                        </td>
                        <td class="leave-reason">{{ $leaveRequest->reason }}</td>
                        <td>
                            <span class="leave-status leave-status-{{ $leaveRequest->status }}">
                                {{ ucfirst($leaveRequest->status) }}
                            </span>
                        </td>
                        <td>
                            @if($leaveRequest->reviewer)
                                <strong>{{ $leaveRequest->reviewer->name }}</strong>
                                <small>{{ $leaveRequest->reviewed_at?->format('d M Y') }}</small>
                                @if($leaveRequest->review_note)
                                    <small>{{ $leaveRequest->review_note }}</small>
                                @endif
                            @else
                                <span class="leave-muted">Awaiting review</span>
                            @endif
                        </td>
                        <td class="leave-actions">
                            @if($canReview && $leaveRequest->status === 'pending' && $leaveRequest->employee->user_id !== auth()->id())
                                <form action="{{ route('leave-requests.review', $leaveRequest) }}"
                                      method="POST" class="leave-review-form">
                                    @csrf
                                    @method('PATCH')
                                    <textarea name="review_note" maxlength="1000"
                                              aria-label="Review note"
                                              placeholder="Optional note"></textarea>
                                    <div>
                                        <button name="status" value="approved"
                                                class="leave-approve-button" type="submit">
                                            Approve
                                        </button>
                                        <button name="status" value="rejected"
                                                class="leave-reject-button" type="submit">
                                            Reject
                                        </button>
                                    </div>
                                </form>
                            @elseif(!$canReview && $leaveRequest->status === 'pending')
                                <form action="{{ route('leave-requests.destroy', $leaveRequest) }}"
                                      method="POST"
                                      onsubmit="return confirm('Cancel this pending leave request?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="leave-reject-button" type="submit">Cancel</button>
                                </form>
                            @else
                                <span class="leave-muted">No action</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $canReview ? 7 : 6 }}" class="leave-empty">
                            No leave requests to show.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="leave-pagination">{{ $leaveRequests->links() }}</div>
</div>

@endsection