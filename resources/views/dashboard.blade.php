@extends('layouts.app')
@section('title', 'Dashboard - Helpdesk Ticketing System')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-1">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $totalTickets }}</div>
                    <div class="stat-label">Total Tickets</div>
                </div>
                <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-2">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $openTickets }}</div>
                    <div class="stat-label">Open</div>
                </div>
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $inProgressTickets }}</div>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $resolvedTickets }}</div>
                    <div class="stat-label">Resolved</div>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-5">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $highPriorityTickets }}</div>
                    <div class="stat-label">High Priority</div>
                </div>
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
        <div class="stat-card stat-gradient-6">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $myTickets }}</div>
                    <div class="stat-label">My Tickets</div>
                </div>
                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Info Row --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-2"><i class="fas fa-users fa-2x" style="color:#7b6b5a;"></i></div>
                <h3 class="fw-bold">{{ $totalRequesters }}</h3>
                <p class="text-muted mb-0">Total Requesters</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-2"><i class="fas fa-folder-open fa-2x" style="color:#5e8a8c;"></i></div>
                <h3 class="fw-bold">{{ $totalCategories }}</h3>
                <p class="text-muted mb-0">Active Categories</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-2"><i class="fas fa-door-closed fa-2x" style="color:#999;"></i></div>
                <h3 class="fw-bold">{{ $closedTickets }}</h3>
                <p class="text-muted mb-0">Closed Tickets</p>
            </div>
        </div>
    </div>
</div>

{{-- Recent Tickets --}}
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clock me-2"></i> Recent Tickets</span>
                <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentTickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Requester</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTickets as $ticket)
                            <tr style="cursor: pointer;" onclick="window.location='{{ route('tickets.show', $ticket) }}'">
                                <td><strong>#{{ $ticket->id }}</strong></td>
                                <td>{{ Str::limit($ticket->subject, 30) }}</td>
                                <td>{{ $ticket->requester->full_name ?? 'N/A' }}</td>
                                <td><span class="badge badge-priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                                <td><span class="badge badge-status-{{ $ticket->status }}">{{ $ticket->status_label }}</span></td>
                                <td class="text-muted">{{ $ticket->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-inbox d-block"></i>
                    <p>No tickets yet. Create your first ticket!</p>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Create Ticket
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-comment-dots me-2"></i> Recent Activity
            </div>
            <div class="card-body">
                @if($recentReplies->count() > 0)
                    @foreach($recentReplies as $reply)
                    <div class="d-flex align-items-start mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="me-3" style="width:32px;height:32px;background:#7b6b5a;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.75rem;flex-shrink:0;">
                            {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div style="min-width:0;">
                            <div class="fw-semibold" style="font-size:0.85rem;">{{ $reply->user->name ?? 'Unknown' }}</div>
                            <div class="text-muted" style="font-size:0.8rem;">
                                {{ Str::limit($reply->message, 50) }}
                            </div>
                            <div class="text-muted" style="font-size:0.75rem;">
                                Ticket #{{ $reply->ticket_id }} · {{ $reply->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state py-4">
                        <i class="fas fa-comment-slash d-block" style="font-size:2rem;"></i>
                        <p class="mt-2 mb-0" style="font-size:0.85rem;">No recent activity</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
