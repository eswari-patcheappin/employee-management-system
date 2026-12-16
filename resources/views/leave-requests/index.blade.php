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
            <span class="leave-eyebrow">{{ $canReview ? 'REQUESTS & APPROVALS' : 'LEAVE MANAGEMENT' }}</span>
            <h1>{{ $canReview ? 'Leave Requests' : 'My Leave Requests' }}</h1>
            <p>{{ $canReview ? 'Review employee time-off requests.' : 'Track and manage your time-off requests.' }}</p>
        </div>

        <div class="leave-heading-actions">
            <span class="leave-request-count">{{ $leaveRequests->total() }} {{ \Illuminate\Support\Str::plural('request', $leaveRequests->total()) }}</span>
            @if($canRequest)
                <a class="leave-primary-button" href="{{ route('leave-requests.create') }}">
                    Request Leave
                </a>
            @endif
        </div>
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
                        <td class="leave-review-details">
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
                                    <input type="hidden" name="review_note" id="review-note-value-{{ $leaveRequest->id }}">
                                    <div>
                                        <button name="status" value="approved"
                                                class="leave-approve-button" type="submit">
                                            Approve
                                        </button>
                                        <button name="status" value="rejected"
                                                class="leave-reject-button" type="submit">
                                            Reject
                                        </button>
                                        <button class="leave-note-button" type="button"
                                                title="Optional note" aria-label="Optional note"
                                                aria-haspopup="dialog"
                                                onclick="const dialog = document.getElementById('review-note-dialog-{{ $leaveRequest->id }}'); dialog.querySelector('textarea').value = document.getElementById('review-note-value-{{ $leaveRequest->id }}').value; dialog.showModal();">
                                            <span aria-hidden="true">✎</span>
                                        </button>
                                    </div>
                                    <dialog class="leave-note-dialog" id="review-note-dialog-{{ $leaveRequest->id }}"
                                            aria-labelledby="review-note-title-{{ $leaveRequest->id }}">
                                        <div class="leave-note-dialog-heading">
                                            <div>
                                                <h2 id="review-note-title-{{ $leaveRequest->id }}">Optional review note</h2>
                                                <p>Add context for your approval or rejection.</p>
                                            </div>
                                            <button class="leave-note-dialog-close" type="button" aria-label="Close note editor"
                                                    onclick="this.closest('dialog').close()">&times;</button>
                                        </div>
                                        <div class="leave-note-field">
                                            <label for="review-note-editor-{{ $leaveRequest->id }}">Review note</label>
                                            <textarea id="review-note-editor-{{ $leaveRequest->id }}" maxlength="1000"
                                                      aria-label="Optional review note"
                                                      placeholder="Write a note for this review"></textarea>
                                        </div>
                                        <div class="leave-note-dialog-actions">
                                            <button type="button" class="leave-note-cancel"
                                                    onclick="this.closest('dialog').close()">Cancel</button>
                                            <button type="button" class="leave-note-save"
                                                    onclick="const dialog = this.closest('dialog'); document.getElementById('review-note-value-{{ $leaveRequest->id }}').value = dialog.querySelector('textarea').value; dialog.close();">Save note</button>
                                        </div>
                                    </dialog>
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

    @if($leaveRequests->total() > 0)
        <div class="leave-pagination">
            <form class="leave-page-size-form" action="{{ route('leave-requests.index') }}" method="GET">
                <label for="leave-per-page">Show</label>
                <input id="leave-per-page" name="per_page" type="number"
                       min="1" max="{{ $leaveRequests->total() }}" value="{{ $perPage }}"
                       inputmode="numeric" required onchange="this.form.submit()">
                <span>of <strong>{{ $leaveRequests->total() }}</strong> requests</span>
            </form>

            <nav class="leave-page-buttons" aria-label="Leave request pagination">
                @if($leaveRequests->onFirstPage())
                    <span class="leave-page-button is-disabled" aria-disabled="true" aria-label="Previous page">&lsaquo;</span>
                @else
                    <a href="{{ $leaveRequests->previousPageUrl() }}" class="leave-page-button" rel="prev" aria-label="Previous page">&lsaquo;</a>
                @endif

                @for($page = max(1, $leaveRequests->currentPage() - 2); $page <= min($leaveRequests->lastPage(), $leaveRequests->currentPage() + 2); $page++)
                    <a href="{{ $leaveRequests->url($page) }}"
                       class="leave-page-button {{ $page === $leaveRequests->currentPage() ? 'is-current' : '' }}"
                       @if($page === $leaveRequests->currentPage()) aria-current="page" @endif>
                        {{ $page }}
                    </a>
                @endfor

                @if($leaveRequests->hasMorePages())
                    <a href="{{ $leaveRequests->nextPageUrl() }}" class="leave-page-button" rel="next" aria-label="Next page">&rsaquo;</a>
                @else
                    <span class="leave-page-button is-disabled" aria-disabled="true" aria-label="Next page">&rsaquo;</span>
                @endif
            </nav>
        </div>
    @endif
</div>

@endsection
