@extends('layouts.app')
@section('title', 'Ticket #' . $ticket->id . ' - Helpdesk Ticketing System')
@section('page-title', 'Ticket #' . $ticket->id)

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tickets.index') }}">Tickets</a></li>
            <li class="breadcrumb-item active">#{{ $ticket->id }}</li>
        </ol>
    </nav>
</div>

<div class="row">
    {{-- Ticket Details --}}
    <div class="col-lg-8 mb-4">
        {{-- Ticket Info Card --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-ticket-alt me-2"></i> {{ $ticket->subject }}</span>
                <div class="d-flex gap-2">
                    @if($ticket->status !== 'closed')
                    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    @endif
                    @if(auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Delete this ticket?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge badge-priority-{{ $ticket->priority }}" style="font-size:0.8rem;">
                        <i class="fas fa-flag me-1"></i> {{ ucfirst($ticket->priority) }} Priority
                    </span>
                    <span class="badge badge-status-{{ $ticket->status }}" style="font-size:0.8rem;">
                        <i class="fas fa-circle me-1" style="font-size:0.5rem;"></i> {{ $ticket->status_label }}
                    </span>
                    <span class="badge bg-light text-dark" style="font-size:0.8rem;">
                        <i class="fas fa-folder me-1"></i> {{ $ticket->category->name ?? 'N/A' }}
                    </span>
                </div>

                <div class="mb-4">
                    <h6 class="fw-semibold text-muted mb-1" style="font-size:0.8rem;">DESCRIPTION</h6>
                    <div style="font-size:0.9rem; line-height:1.6; white-space: pre-wrap;">{{ $ticket->description }}</div>
                </div>

                <div class="row" style="font-size:0.85rem;">
                    <div class="col-md-6 mb-2">
                        <span class="text-muted">Requester:</span>
                        <strong>{{ $ticket->requester->full_name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted">Assigned To:</span>
                        <strong>{{ $ticket->assignedUser->name ?? 'Unassigned' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted">Created By:</span>
                        <strong>{{ $ticket->creator->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted">Created:</span>
                        <strong>{{ $ticket->created_at->format('M d, Y h:i A') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Conversation Timeline --}}
        <div class="card">
            <div class="card-header">
                <i class="fas fa-comments me-2"></i> Conversation ({{ $ticket->replies->count() }})
            </div>
            <div class="card-body">
                @if($ticket->replies->count() > 0)
                <div class="timeline">
                    @foreach($ticket->replies as $reply)
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $reply->reply_type === 'internal_note' ? 'note' : ($reply->reply_type === 'status_change' ? 'status' : '') }}"></div>
                        <div class="timeline-content">
                            <div class="timeline-meta">
                                <div>
                                    <strong>{{ $reply->user->name ?? 'Unknown' }}</strong>
                                    @if($reply->reply_type !== 'reply')
                                        <span class="badge {{ $reply->reply_type === 'internal_note' ? 'bg-warning text-dark' : 'bg-info' }}" style="font-size:0.7rem;">
                                            {{ $reply->reply_type_label }}
                                        </span>
                                    @endif
                                </div>
                                <span>{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                            <div style="font-size:0.875rem; white-space: pre-wrap;">{{ $reply->message }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state py-3">
                    <i class="fas fa-comment-slash d-block" style="font-size:2rem;"></i>
                    <p class="mt-2 mb-0">No replies yet.</p>
                </div>
                @endif

                {{-- Reply Form --}}
                @if($ticket->status !== 'closed')
                <hr>
                <h6 class="fw-semibold mb-3"><i class="fas fa-reply me-1"></i> Add Reply</h6>
                <form method="POST" action="{{ route('ticket-replies.store') }}">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

                    <div class="mb-3">
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="3" placeholder="Type your reply..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <select name="reply_type" class="form-select form-select-sm" style="width:auto;">
                                <option value="reply">Reply</option>
                                @if(auth()->user()->role !== 'requester')
                                <option value="internal_note">Internal Note</option>
                                @endif
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-paper-plane me-1"></i> Send Reply
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-secondary mt-3 text-center mb-0">
                    <i class="fas fa-lock me-1"></i> This ticket is closed and cannot receive new replies.
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Sidebar Actions --}}
    <div class="col-lg-4 mb-4">
        {{-- Quick Status Update --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-sync-alt me-2"></i> Quick Actions
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tickets.update-status', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Update Status</label>
                        <select name="status" class="form-select form-select-sm">
                            @foreach($ticket->allowedNextStatuses() as $status => $order)
                                <option value="{{ $status }}" {{ $ticket->status == $status ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-check me-1"></i> Update Status
                    </button>
                </form>

                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'supervisor')
                <hr>
                <form method="POST" action="{{ route('tickets.assign', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Assign To Agent</label>
                        <select name="assigned_user_id" class="form-select form-select-sm">
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $ticket->assigned_user_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                        <i class="fas fa-user-check me-1"></i> Assign Agent
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Ticket Info --}}
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i> Ticket Info
            </div>
            <div class="card-body" style="font-size:0.85rem;">
                <div class="mb-3">
                    <div class="text-muted mb-1">Ticket ID</div>
                    <div class="fw-semibold">#{{ $ticket->id }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Priority</div>
                    <span class="badge badge-priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Status</div>
                    <span class="badge badge-status-{{ $ticket->status }}">{{ $ticket->status_label }}</span>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Category</div>
                    <div class="fw-semibold">{{ $ticket->category->name ?? 'N/A' }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Requester</div>
                    <div class="fw-semibold">
                        <a href="{{ route('requesters.show', $ticket->requester_id) }}" class="text-decoration-none">
                            {{ $ticket->requester->full_name ?? 'N/A' }}
                        </a>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Assigned To</div>
                    <div class="fw-semibold">{{ $ticket->assignedUser->name ?? 'Unassigned' }}</div>
                </div>
                <div class="mb-3">
                    <div class="text-muted mb-1">Created</div>
                    <div>{{ $ticket->created_at->format('M d, Y h:i A') }}</div>
                </div>
                <div>
                    <div class="text-muted mb-1">Last Updated</div>
                    <div>{{ $ticket->updated_at->format('M d, Y h:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
