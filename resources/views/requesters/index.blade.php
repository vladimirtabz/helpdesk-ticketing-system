@extends('layouts.app')
@section('title', 'Requesters - Helpdesk Ticketing System')
@section('page-title', 'Requesters')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Requesters</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('requesters.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add Requester
    </a>
</div>

{{-- Search --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('requesters.index') }}">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search requesters by name, email, or department..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Search</button>
                @if(request('search'))
                    <a href="{{ route('requesters.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($requesters->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requesters as $requester)
                    <tr>
                        <td><strong>#{{ $requester->id }}</strong></td>
                        <td>
                            <a href="{{ route('requesters.show', $requester) }}" class="text-decoration-none fw-semibold">
                                {{ $requester->full_name }}
                            </a>
                        </td>
                        <td>{{ $requester->email }}</td>
                        <td>{{ $requester->phone }}</td>
                        <td>{{ $requester->department ?? '—' }}</td>
                        <td class="text-muted">{{ $requester->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('requesters.show', $requester) }}" class="btn btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('requesters.edit', $requester) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('requesters.destroy', $requester) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this requester?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $requesters->withQueryString()->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-users d-block"></i>
            <h5>No Requesters Found</h5>
            <p class="text-muted">Start by adding your first requester.</p>
            <a href="{{ route('requesters.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add Requester
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
