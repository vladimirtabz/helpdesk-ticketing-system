@extends('layouts.app')
@section('title', 'Tickets - Helpdesk Ticketing System')
@section('page-title', 'Tickets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Tickets</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Create Ticket
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('tickets.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search tickets..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">All Priority</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="category_id" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary flex-fill" type="submit"><i class="fas fa-filter me-1"></i> Filter</button>
                        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($tickets->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject</th>
                        <th>Requester</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr>
                        <td><strong>#{{ $ticket->id }}</strong></td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-decoration-none fw-semibold">
                                {{ Str::limit($ticket->subject, 30) }}
                            </a>
                        </td>
                        <td>{{ $ticket->requester->full_name ?? 'N/A' }}</td>
                        <td><span class="badge bg-light text-dark">{{ $ticket->category->name ?? 'N/A' }}</span></td>
                        <td><span class="badge badge-priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge badge-status-{{ $ticket->status }}">{{ $ticket->status_label }}</span></td>
                        <td>{{ $ticket->assignedUser->name ?? 'Unassigned' }}</td>
                        <td class="text-muted">{{ $ticket->created_at->diffForHumans() }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($ticket->status !== 'closed')
                                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="d-inline" onsubmit="return confirm('Delete this ticket?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $tickets->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-ticket-alt d-block"></i>
            <h5>No Tickets Found</h5>
            <p class="text-muted">Create a new support ticket to get started.</p>
            <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Create Ticket
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
