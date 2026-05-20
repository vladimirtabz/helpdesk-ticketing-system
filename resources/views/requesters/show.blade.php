@extends('layouts.app')
@section('title', $requester->full_name . ' - Helpdesk Ticketing System')
@section('page-title', 'Requester Details')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('requesters.index') }}">Requesters</a></li>
            <li class="breadcrumb-item active">{{ $requester->full_name }}</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center p-4">
                <div class="user-avatar mx-auto mb-3" style="width:64px;height:64px;font-size:1.5rem;">
                    {{ strtoupper(substr($requester->first_name, 0, 1)) }}{{ strtoupper(substr($requester->last_name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $requester->full_name }}</h5>
                <p class="text-muted mb-3">{{ $requester->department ?? 'No Department' }}</p>

                <div class="text-start">
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="fas fa-envelope text-muted" style="width:20px;"></i>
                        <span style="font-size:0.875rem;">{{ $requester->email }}</span>
                    </div>
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <i class="fas fa-phone text-muted" style="width:20px;"></i>
                        <span style="font-size:0.875rem;">{{ $requester->phone }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-calendar text-muted" style="width:20px;"></i>
                        <span style="font-size:0.875rem;">Joined {{ $requester->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('requesters.edit', $requester) }}" class="btn btn-outline-warning btn-sm flex-fill">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('requesters.destroy', $requester) }}" onsubmit="return confirm('Delete this requester?')" class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-ticket-alt me-2"></i> Tickets ({{ $requester->tickets->count() }})
            </div>
            <div class="card-body p-0">
                @if($requester->tickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requester->tickets as $ticket)
                            <tr style="cursor:pointer;" onclick="window.location='{{ route('tickets.show', $ticket) }}'">
                                <td><strong>#{{ $ticket->id }}</strong></td>
                                <td>{{ Str::limit($ticket->subject, 35) }}</td>
                                <td>{{ $ticket->category->name ?? 'N/A' }}</td>
                                <td><span class="badge badge-priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                                <td><span class="badge badge-status-{{ $ticket->status }}">{{ $ticket->status_label }}</span></td>
                                <td class="text-muted">{{ $ticket->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state py-4">
                    <i class="fas fa-inbox d-block" style="font-size:2rem;"></i>
                    <p class="mt-2 mb-0">No tickets from this requester.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
