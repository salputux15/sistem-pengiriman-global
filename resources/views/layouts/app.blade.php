<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Monitoring Salsa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <style>
        :root {
            --bg-main: #f4f6f9;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-hover: #1e293b;
            --sidebar-active-bg: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --sidebar-active-text: #ffffff;
            --topbar-bg: #ffffff;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --accent: #6366f1;
            
            --sidebar-width: 280px;
            --topbar-height: 70px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* === LAYOUT SHELL === */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* === SIDEBAR === */
        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        }
        
        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 24px;
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            letter-spacing: 0.5px;
            background: rgba(0,0,0,0.2);
        }
        .sidebar-brand i {
            margin-right: 12px;
            font-size: 1.5rem;
            color: #8b5cf6;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 20px 16px;
        }
        
        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background-color: rgba(255,255,255,0.1);
            border-radius: 4px;
        }

        .menu-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #475569;
            letter-spacing: 1.5px;
            margin: 24px 0 8px 16px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            margin-bottom: 6px;
        }
        .menu-link i {
            font-size: 1.3rem;
            margin-right: 14px;
            opacity: 0.8;
            transition: all 0.25s ease;
        }
        
        .menu-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
            transform: translateX(4px);
        }
        .menu-link:hover i {
            opacity: 1;
            transform: scale(1.1);
        }

        .menu-link.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }
        .menu-link.active i {
            opacity: 1;
        }

        /* === MAIN CONTENT WRAPPER === */
        .app-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* === TOPBAR === */
        .app-topbar {
            height: var(--topbar-height);
            background-color: var(--topbar-bg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .topbar-search {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            padding: 8px 16px;
            border-radius: 20px;
            width: 300px;
        }
        .topbar-search i {
            color: #94a3b8;
            margin-right: 8px;
        }
        .topbar-search input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 0.9rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 12px;
            border-radius: 30px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .user-profile:hover {
            background: #f1f5f9;
            cursor: pointer;
        }
        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .user-info {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-primary);
            line-height: 1.2;
        }
        .user-role {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        /* === CONTENT AREA === */
        .app-content {
            padding: 32px;
            flex: 1;
        }

        /* === OVERRIDING CARDS FOR PREMIUM LOOK === */
        .card {
            background-color: var(--card-bg);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            font-weight: 700;
            font-size: 1rem;
            padding: 20px 24px;
            color: var(--text-primary);
        }
        .card-body {
            padding: 24px;
        }

        /* === OTHER TWEAKS === */
        .stat-value { font-size: 2.2rem; font-weight: 800; }
        
        /* Form & Tables to match modern look */
        .form-select, .form-control {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
            font-size: 0.95rem;
        }
        .form-select:focus, .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }
        .table {
            --bs-table-bg: transparent;
            vertical-align: middle;
        }
        .table th {
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }
        .table td {
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        
        /* Maps */
        #map, #portMap {
            height: 400px;
            width: 100%;
            border-radius: 16px;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);
            z-index: 1;
        }
        
        /* Fix old stat-card h1-h6 color overwrites if any */
        .stat-card h1, .stat-card h2, .stat-card h3,
        .stat-card h4, .stat-card h5, .stat-card h6,
        .stat-card p, .stat-card span, .stat-card small,
        .stat-card div { color: #ffffff !important; }

        @media (max-width: 768px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="app-container">
    <!-- Sidebar -->
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <i class="ph-fill ph-waves"></i>
            SalsaMonitor
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-header">Overview</div>
            <a href="/" class="menu-link {{ request()->is('/') ? 'active' : '' }}">
                <i class="ph ph-squares-four"></i> Dashboard
            </a>
            <a href="{{ route('articles.index') }}" class="menu-link {{ request()->is('articles*') ? 'active' : '' }}">
                <i class="ph ph-newspaper"></i> Berita & Artikel
            </a>

            <div class="menu-header">Analytics & Tools</div>
            <a href="/compare" class="menu-link {{ request()->is('compare') ? 'active' : '' }}">
                <i class="ph ph-chart-bar"></i> Komparasi Negara
            </a>
            <a href="/ports" class="menu-link {{ request()->is('ports') ? 'active' : '' }}">
                <i class="ph ph-anchor"></i> Peta Pelabuhan
            </a>
            <a href="{{ route('currency.compare') }}" class="menu-link {{ request()->is('currency-compare') ? 'active' : '' }}">
                <i class="ph ph-currency-circle-dollar"></i> Komparasi Kurs
            </a>
            <a href="{{ route('simulation.index') }}" class="menu-link {{ request()->is('simulation') ? 'active' : '' }}">
                <i class="ph ph-package"></i> Simulasi Pengiriman
            </a>

            <div class="menu-header">Tracking</div>
            <a href="/watchlist" class="menu-link {{ request()->is('watchlist') ? 'active' : '' }}">
                <i class="ph ph-star"></i> Watchlist
            </a>

            @auth
            @if(auth()->user()->isAdmin())
            <div class="menu-header">Administration</div>
            <a href="{{ route('admin.users.index') }}" class="menu-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="ph ph-users"></i> Manajemen User
            </a>
            <a href="{{ route('admin.articles.index') }}" class="menu-link {{ request()->is('admin/articles*') ? 'active' : '' }}">
                <i class="ph ph-files"></i> Manajemen Artikel
            </a>
            @endif
            @endauth
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <main class="app-main">
        <!-- Topbar -->
        <header class="app-topbar">
            <div class="topbar-search">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" placeholder="Search everywhere...">
            </div>

            <div class="topbar-actions d-flex align-items-center gap-3">
                <button class="btn btn-light rounded-circle" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;border:1px solid #e2e8f0;">
                    <i class="ph ph-bell" style="font-size:1.2rem;color:#64748b;"></i>
                </button>
                
                @auth
                <div class="dropdown">
                    <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                        <div class="user-info d-none d-md-flex">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role">{{ auth()->user()->isAdmin() ? 'Administrator' : 'User' }}</span>
                        </div>
                        <i class="ph ph-caret-down text-muted ms-1"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px; margin-top:10px;">
                        <li><a class="dropdown-item py-2" href="#"><i class="ph ph-user me-2"></i> My Profile</a></li>
                        <li><a class="dropdown-item py-2" href="#"><i class="ph ph-gear me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="ph ph-sign-out me-2"></i> Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </header>

        <!-- Page Content -->
        <div class="app-content">
            @yield('content')
        </div>
    </main>
</div>

<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@yield('scripts')
</body>
</html>
