<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Administration | Chronotachygraphe Detroit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">

<!-- ── Sidebar ────────────────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="{{ asset('Chronotachygraphe logo.png') }}" alt="Chronotachygraphe Detroit Logo" style="height: 40px; width: auto; object-fit: contain;">
        </div>
        <button class="sidebar-close" id="sidebar-close">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
        <div class="user-info">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="user-role">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <span class="nav-section-title">Principal</span>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i><span>Tableau de bord</span>
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="nav-item {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i><span>Rendez-vous</span>
                @php $pendingCount = \App\Models\Appointment::where('status','planifie')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="nav-badge">{{ $pendingCount }}</span>
                @endif
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-section-title">Gestion</span>
            <a href="{{ route('admin.clients.index') }}" class="nav-item {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
                <i class="fas fa-users"></i><span>Clients</span>
            </a>
            <a href="{{ route('admin.vehicles.index') }}" class="nav-item {{ request()->routeIs('admin.vehicles*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i><span>Véhicules</span>
            </a>
            <a href="{{ route('admin.services.index') }}" class="nav-item {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                <i class="fas fa-cogs"></i><span>Services</span>
            </a>

        </div>

        <div class="nav-section">
            <span class="nav-section-title">Commercial</span>
            <a href="{{ route('admin.prospects.index') }}" class="nav-item {{ request()->routeIs('admin.prospects*') ? 'active' : '' }}">
                <i class="fas fa-handshake"></i><span>Prospects</span>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-section-title">Communication</span>
            <a href="{{ route('admin.contacts.index') }}" class="nav-item {{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i><span>Messages</span>
                @php $unread = \App\Models\Contact::where('read', false)->count(); @endphp
                @if($unread > 0)
                    <span class="nav-badge">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('admin.blog.index') }}" class="nav-item {{ request()->routeIs('admin.blog*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i><span>Blog</span>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-section-title">Site web</span>
            <a href="{{ route('home') }}" class="nav-item" target="_blank">
                <i class="fas fa-globe"></i><span>Voir le site</span>
                <i class="fas fa-external-link-alt nav-item-ext"></i>
            </a>
        </div>

        <div class="nav-section">
            <span class="nav-section-title">Configuration</span>
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="fas fa-sliders-h"></i><span>Paramètres du Site</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item logout-btn">
                <i class="fas fa-sign-out-alt"></i><span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>

<!-- ── Main Wrapper ────────────────────────────────────────────────── -->
<div class="admin-main" id="admin-main">
    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-breadcrumb">
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </div>
        </div>
        <div class="topbar-right">
            <!-- Search -->
            <div class="topbar-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher un client..." id="global-search">
            </div>
            <!-- Alerts -->
            @php $criticalVehicles = \App\Models\Vehicle::whereDate('next_check_date', '<=', now()->addDays(7))->count(); @endphp
            @if($criticalVehicles > 0)
            <a href="{{ route('admin.vehicles.index', ['urgency'=>'critical']) }}" class="topbar-alert" title="{{ $criticalVehicles }} véhicule(s) critiques">
                <i class="fas fa-exclamation-triangle"></i>
                <span class="alert-dot">{{ $criticalVehicles }}</span>
            </a>
            @endif
            <!-- User menu -->
            <div class="topbar-user">
                <div class="user-avatar-sm">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </div>
    </header>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="admin-alert success" id="admin-alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="admin-alert error" id="admin-alert">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <!-- Page content -->
    <div class="admin-content">
        @yield('content')
    </div>
</div>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
