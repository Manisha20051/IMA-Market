<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin') - IMA MARKET Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --accent: #00d4ff; --bg: #060a12; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: #f1f5f9; min-height: 100vh; }
        .admin-shell { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 260px; flex-shrink: 0;
            background: rgba(15,22,35,0.95);
            border-right: 1px solid rgba(255,255,255,0.06);
            padding: 1.5rem 1rem;
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
        }
        .admin-main { flex: 1; padding: 2rem; overflow-x: hidden; }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 1rem; border-radius: 10px;
            color: #94a3b8; font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s; margin-bottom: 0.25rem;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(0,212,255,0.1); color: var(--accent);
        }
        .stat-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 1.25rem;
        }
        .glass-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px;
        }
        .btn-admin {
            background: linear-gradient(135deg, #00d4ff, #0066ff);
            color: #000; font-weight: 700; padding: 0.6rem 1.25rem;
            border-radius: 10px; border: none; cursor: pointer;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.85rem;
        }
        .btn-admin-outline {
            background: transparent; border: 1px solid rgba(255,255,255,0.15);
            color: #e2e8f0; padding: 0.6rem 1.25rem; border-radius: 10px;
            text-decoration: none; font-size: 0.85rem;
        }
        table.admin-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        table.admin-table th { text-align: left; padding: 0.75rem 1rem; color: #64748b; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.06); }
        table.admin-table td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.04); }
        .badge { padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; }
        @media (max-width: 768px) {
            .admin-shell { flex-direction: column; }
            .admin-sidebar { width: 100%; height: auto; position: relative; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('home') }}" class="block mb-6">
            <span class="text-xl font-bold" style="background:linear-gradient(135deg,#00d4ff,#0066ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">IMA MARKET</span>
            <span class="block text-xs text-gray-500 mt-0.5">Platform Console</span>
        </a>
        <nav>
            <a href="{{ route('super-admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('super-admin.seller-applications.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.seller-applications.*') ? 'active' : '' }}">🏪 Seller Applications</a>
            <a href="{{ route('super-admin.verified-sellers.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.verified-sellers.*') ? 'active' : '' }}">✓ Verified Sellers</a>
            <a href="{{ route('super-admin.orders-monitor.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.orders-monitor.*') ? 'active' : '' }}">🧾 Orders Monitor</a>
            <a href="{{ route('super-admin.disputes.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.disputes.*') ? 'active' : '' }}">⚖️ Disputes</a>
            <a href="{{ route('super-admin.coupons.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.coupons.*') ? 'active' : '' }}">🎟️ Coupons</a>
            <a href="{{ route('super-admin.analytics.index') }}" class="sidebar-link {{ request()->routeIs('super-admin.analytics.*') ? 'active' : '' }}">📈 Analytics</a>
        </nav>
        <div class="mt-8 pt-4 border-t border-white/5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left border-0 bg-transparent cursor-pointer">Logout</button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="mb-4 p-3 rounded-lg bg-cyan-500/10 border border-cyan-500/30 text-cyan-300 text-sm">{{ session('info') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
