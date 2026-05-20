@extends('layouts.app')
@section('title', 'Reports - Helpdesk Ticketing System')
@section('page-title', 'Reports')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Reports</li>
        </ol>
    </nav>
</div>

{{-- Date Filter & Export Controls --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <i class="fas fa-filter me-2"></i> Generate Report
        </div>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-download me-1"></i> Export CSV
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('reports.export.summary', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}">
                        <i class="fas fa-chart-pie me-2 text-muted"></i> Ticket Summary
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('reports.export.categories', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}">
                        <i class="fas fa-folder me-2 text-muted"></i> Category Report
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('reports.export.agents', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}">
                        <i class="fas fa-user-tie me-2 text-muted"></i> Agent Performance
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('reports.export.tickets', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}">
                        <i class="fas fa-list me-2 text-muted"></i> All Tickets (Full)
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4 col-sm-6">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" class="form-control form-control-sm" id="date_from" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4 col-sm-6">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" class="form-control form-control-sm" id="date_to" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-sync-alt me-1"></i> Generate
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Clear
                    </a>
                </div>
            </div>
        </form>
        @if($dateFrom || $dateTo)
        <div class="mt-3">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Showing results
                @if($dateFrom) from <strong>{{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}</strong> @endif
                @if($dateTo) to <strong>{{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}</strong> @endif
            </small>
        </div>
        @endif
    </div>
</div>

{{-- Ticket Status Overview --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fas fa-chart-pie me-2"></i> Ticket Status Overview</span>
        <a href="{{ route('reports.export.summary', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-outline-secondary" title="Export Summary">
            <i class="fas fa-download"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $openTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">Open</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-info border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $inProgressTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">In Progress</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $pendingTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">Pending</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $resolvedTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">Resolved</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-secondary border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $closedTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">Closed</div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-dark border-4 h-100">
                    <div class="card-body p-3 text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $totalTickets }}</div>
                        <div class="small text-muted fw-bold text-uppercase mt-1">Total</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Bar --}}
        @if($totalTickets > 0)
        <div class="mt-4 px-2">
            <div class="progress" style="height: 12px; border-radius: 6px;">
                @if($openTickets > 0)
                <div class="progress-bar bg-primary" style="width:{{ ($openTickets/$totalTickets)*100 }}%" title="Open: {{ $openTickets }}"></div>
                @endif
                @if($inProgressTickets > 0)
                <div class="progress-bar bg-info" style="width:{{ ($inProgressTickets/$totalTickets)*100 }}%" title="In Progress: {{ $inProgressTickets }}"></div>
                @endif
                @if($pendingTickets > 0)
                <div class="progress-bar bg-warning" style="width:{{ ($pendingTickets/$totalTickets)*100 }}%" title="Pending: {{ $pendingTickets }}"></div>
                @endif
                @if($resolvedTickets > 0)
                <div class="progress-bar bg-success" style="width:{{ ($resolvedTickets/$totalTickets)*100 }}%" title="Resolved: {{ $resolvedTickets }}"></div>
                @endif
                @if($closedTickets > 0)
                <div class="progress-bar bg-secondary" style="width:{{ ($closedTickets/$totalTickets)*100 }}%" title="Closed: {{ $closedTickets }}"></div>
                @endif
            </div>
            <div class="d-flex flex-wrap gap-4 mt-3 justify-content-center" style="font-size:0.8rem;">
                <span class="text-muted fw-semibold"><i class="fas fa-circle text-primary mx-1" style="font-size:0.6rem;"></i> Open</span>
                <span class="text-muted fw-semibold"><i class="fas fa-circle text-info mx-1" style="font-size:0.6rem;"></i> In Progress</span>
                <span class="text-muted fw-semibold"><i class="fas fa-circle text-warning mx-1" style="font-size:0.6rem;"></i> Pending</span>
                <span class="text-muted fw-semibold"><i class="fas fa-circle text-success mx-1" style="font-size:0.6rem;"></i> Resolved</span>
                <span class="text-muted fw-semibold"><i class="fas fa-circle text-secondary mx-1" style="font-size:0.6rem;"></i> Closed</span>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Priority Distribution --}}
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-flag me-2"></i> Priority Distribution
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 h-100 bg-light">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-success text-white me-3 shadow-sm" style="width:48px;height:48px;">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Low Priority</div>
                            <div class="fs-4 fw-bold text-dark">{{ $lowPriority }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 h-100 bg-light">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-info text-white me-3 shadow-sm" style="width:48px;height:48px;">
                            <i class="fas fa-minus"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Medium Priority</div>
                            <div class="fs-4 fw-bold text-dark">{{ $mediumPriority }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 h-100 bg-light">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-warning text-dark me-3 shadow-sm" style="width:48px;height:48px;">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">High Priority</div>
                            <div class="fs-4 fw-bold text-dark">{{ $highPriority }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 h-100 bg-light">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger text-white me-3 shadow-sm" style="width:48px;height:48px;">
                            <i class="fas fa-exclamation"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold text-uppercase">Urgent Priority</div>
                            <div class="fs-4 fw-bold text-dark">{{ $urgentPriority }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Category Report --}}
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fas fa-folder me-2"></i> Tickets by Category</span>
                <a href="{{ route('reports.export.categories', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-outline-secondary" title="Export Categories">
                    <i class="fas fa-download"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if($categoryReport->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th class="text-center">Tickets</th>
                                <th>Distribution</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categoryReport as $cat)
                            <tr>
                                <td class="fw-semibold align-middle">{{ $cat->name }}</td>
                                <td class="text-center align-middle">{{ $cat->tickets_count }}</td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:6px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width:{{ $totalTickets > 0 ? ($cat->tickets_count/$totalTickets)*100 : 0 }}%;"
                                                aria-valuenow="{{ $cat->tickets_count }}" aria-valuemin="0" aria-valuemax="{{ $totalTickets }}">
                                            </div>
                                        </div>
                                        <span class="small text-muted fw-bold" style="width:35px;text-align:right;">{{ $totalTickets > 0 ? round(($cat->tickets_count/$totalTickets)*100) : 0 }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state py-4">
                    <i class="fas fa-chart-bar d-block" style="font-size:2rem;"></i>
                    <p class="mt-2 mb-0">No category data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Agent Performance --}}
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fas fa-user-tie me-2"></i> Agent Performance</span>
                <a href="{{ route('reports.export.agents', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-outline-secondary" title="Export Agents">
                    <i class="fas fa-download"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if($agentReport->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Agent</th>
                                <th class="text-center">Assigned</th>
                                <th class="text-center">Resolved</th>
                                <th class="text-center">Open</th>
                                <th class="text-center">Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($agentReport as $agent)
                            <tr>
                                <td class="fw-semibold">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary border" style="width:32px;height:32px;">
                                            <i class="fas fa-user text-muted" style="font-size: 0.8rem;"></i>
                                        </div>
                                        <span>{{ $agent->name }}</span>
                                    </div>
                                </td>
                                <td class="text-center align-middle text-muted fw-semibold">{{ $agent->assigned_tickets_count }}</td>
                                <td class="text-center align-middle"><span class="text-success fw-bold">{{ $agent->resolved_tickets_count }}</span></td>
                                <td class="text-center align-middle"><span class="text-warning fw-bold">{{ $agent->open_tickets_count }}</span></td>
                                <td class="text-center align-middle">
                                    @if($agent->assigned_tickets_count > 0)
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <i class="fas {{ ($agent->resolved_tickets_count / $agent->assigned_tickets_count) >= 0.7 ? 'fa-arrow-up text-success' : 'fa-arrow-down text-warning' }}" style="font-size: 0.7rem;"></i>
                                            <span class="fw-bold {{ ($agent->resolved_tickets_count / $agent->assigned_tickets_count) >= 0.7 ? 'text-success' : 'text-warning' }}">
                                                {{ round(($agent->resolved_tickets_count / $agent->assigned_tickets_count) * 100) }}%
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-muted small fw-semibold border rounded px-2 bg-light">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state py-4">
                    <i class="fas fa-users d-block" style="font-size:2rem;"></i>
                    <p class="mt-2 mb-0">No agent data available.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
