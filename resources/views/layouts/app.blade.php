<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk Ticketing System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0ece4;
            color: #333;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background-color: #f7f3ed;
            border-right: 1px solid #ddd5c9;
            padding-top: 1rem;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .brand {
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border-bottom: 1px solid #ddd5c9;
            padding-bottom: 1rem;
            margin-bottom: 0.5rem;
        }

        .sidebar .brand-icon {
            width: 36px;
            height: 36px;
            background-color: #7b6b5a;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
        }

        .sidebar .brand h5 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: #5a4a3a;
            line-height: 1.2;
        }

        .sidebar .nav-section {
            padding: 0.5rem 1.25rem 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a09080;
            font-weight: 600;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.55rem 1.25rem;
            color: #6b5d50;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .sidebar .nav-link:hover {
            background-color: #ebe5db;
            color: #4a3a2a;
        }

        .sidebar .nav-link.active {
            background-color: #e5ddd2;
            color: #4a3a2a;
            font-weight: 600;
            border-left: 3px solid #7b6b5a;
        }

        .sidebar .nav-link i {
            width: 18px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
        }

        /* Top Bar */
        .top-bar {
            background-color: #fff;
            border-bottom: 1px solid #ddd5c9;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .top-bar h1 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            color: #4a3a2a;
        }

        .top-bar .user-info {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.85rem;
        }

        .top-bar .user-avatar {
            width: 32px;
            height: 32px;
            background-color: #7b6b5a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .top-bar .user-name {
            font-weight: 600;
            color: #4a3a2a;
        }

        .top-bar .user-role {
            font-size: 0.75rem;
            color: #999;
            text-transform: capitalize;
        }

        /* Page Content */
        .page-content {
            padding: 1.25rem;
        }

        /* Cards */
        .card {
            border: 1px solid #ddd5c9;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #ddd5c9;
            padding: 0.75rem 1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 8px;
            padding: 1rem;
            color: #fff;
        }

        .stat-card .stat-icon {
            font-size: 1.5rem;
            opacity: 0.7;
        }

        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0.25rem 0;
        }

        .stat-card .stat-label {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .stat-gradient-1 { background-color: #7b6b5a; }
        .stat-gradient-2 { background-color: #5e8a8c; }
        .stat-gradient-3 { background-color: #c49a4a; }
        .stat-gradient-4 { background-color: #6b8e5e; }
        .stat-gradient-5 { background-color: #c05e4a; }
        .stat-gradient-6 { background-color: #a08868; }

        /* Badges */
        .badge-priority-low { background-color: #dcfce7; color: #166534; }
        .badge-priority-medium { background-color: #e0f2fe; color: #075985; }
        .badge-priority-high { background-color: #fef3c7; color: #92400e; }
        .badge-priority-urgent { background-color: #fee2e2; color: #991b1b; }

        .badge-status-open { background-color: #dbeafe; color: #1e40af; }
        .badge-status-in_progress { background-color: #e0f2fe; color: #075985; }
        .badge-status-pending { background-color: #fef3c7; color: #92400e; }
        .badge-status-resolved { background-color: #dcfce7; color: #166534; }
        .badge-status-closed { background-color: #f1f5f9; color: #475569; }

        /* Tables */
        .table {
            font-size: 0.85rem;
        }

        .table th {
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        .table td {
            vertical-align: middle;
        }

        /* Buttons */
        .btn-primary {
            background-color: #7b6b5a;
            border-color: #7b6b5a;
        }

        .btn-primary:hover {
            background-color: #5a4a3a;
            border-color: #5a4a3a;
        }

        /* Forms */
        .form-control:focus, .form-select:focus {
            border-color: #7b6b5a;
            box-shadow: 0 0 0 2px rgba(123, 107, 90, 0.15);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Alert */
        .alert {
            border-radius: 6px;
            font-size: 0.85rem;
            border: none;
        }

        /* Pagination */
        .pagination .page-item.active .page-link {
            background-color: #7b6b5a;
            border-color: #7b6b5a;
        }

        .pagination .page-link {
            color: #5a4a3a;
        }

        /* Timeline */
        .timeline-item {
            padding-left: 2rem;
            padding-bottom: 1rem;
            border-left: 2px solid #ddd5c9;
            margin-left: 1rem;
        }

        .timeline-item:last-child {
            border-left-color: transparent;
        }

        .timeline-item .timeline-dot {
            position: absolute;
            left: -0.45rem;
            top: 0;
            width: 0.85rem;
            height: 0.85rem;
            border-radius: 50%;
            background: #7b6b5a;
            border: 2px solid #fff;
        }

        .timeline-item .timeline-dot.note {
            background: #c49a4a;
        }

        .timeline-item .timeline-dot.status {
            background: #5e8a8c;
        }

        .timeline-item .timeline-content {
            background: #faf7f2;
            border-radius: 6px;
            padding: 0.75rem;
            border: 1px solid #ddd5c9;
        }

        .timeline-item .timeline-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #999;
            margin-bottom: 0.4rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 2rem 1rem;
            color: #999;
        }

        .empty-state i {
            font-size: 2.5rem;
            color: #ccc;
            margin-bottom: 0.5rem;
        }

        /* Mobile */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #4a3a2a;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h5>Helpdesk<br>Ticketing</h5>
        </div>

        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="nav-section">Support</div>
        <a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}">
            <i class="fas fa-ticket-alt"></i> Tickets
        </a>
        <a href="{{ route('requesters.index') }}" class="nav-link {{ request()->routeIs('requesters.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Requesters
        </a>
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="fas fa-folder-open"></i> Categories
        </a>

        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'supervisor')
        <div class="nav-section">Management</div>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Reports
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i> User Management
        </a>
        @endif

        <div class="nav-section">Account</div>
        <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 text-start" style="background:none;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="d-flex align-items-center gap-2">
                <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="user-info">
                <div class="text-end d-none d-md-block">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role }}</div>
                </div>
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
