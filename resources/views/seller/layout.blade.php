<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seller') - IMA MARKET</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --accent: #fbbf24; --accent2: #00d4ff; --bg: #060a12; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: #f1f5f9; min-height: 100vh; }
        .seller-shell { display: flex; min-height: 100vh; }
        .seller-sidebar {
            width: 260px; flex-shrink: 0;
            background: rgba(15,22,35,0.95);
            border-right: 1px solid rgba(255,255,255,0.06);
            padding: 1.5rem 1rem;
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
        }
        .seller-main { flex: 1; padding: 2rem; overflow-x: hidden; }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 1rem; border-radius: 10px;
            color: #94a3b8; font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s; margin-bottom: 0.25rem;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(251,191,36,0.1); color: var(--accent);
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
        .btn-seller {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #000; font-weight: 700; padding: 0.6rem 1.25rem;
            border-radius: 10px; border: none; cursor: pointer;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.85rem;
        }
        .form-input-seller {
            width: 100%; background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px; padding: 0.65rem 1rem;
            color: #f1f5f9; font-size: 0.875rem;
        }
        .form-input-seller:focus { outline: none; border-color: #fbbf24; }
        table.seller-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        table.seller-table th { text-align: left; padding: 0.75rem 1rem; color: #64748b; border-bottom: 1px solid rgba(255,255,255,0.06); }
        table.seller-table td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.04); }
        @media (max-width: 768px) {
            .seller-shell { flex-direction: column; }
            .seller-sidebar { width: 100%; height: auto; position: relative; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="seller-shell">
    <aside class="seller-sidebar">
        <a href="{{ route('home') }}" class="block mb-6">
            <span class="text-xl font-bold" style="background:linear-gradient(135deg,#fbbf24,#f59e0b);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">IMA MARKET</span>
            <span class="block text-xs text-gray-500 mt-0.5">Seller Stall</span>
        </a>
        @if(auth()->user()->stall)
        <div class="mb-4 p-3 rounded-xl border border-amber-500/20 bg-amber-500/5">
            <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->stall->name }}</p>
            @if(auth()->user()->stall->verified)
            <span class="text-[10px] font-bold text-emerald-400 uppercase">✓ Verified Stall</span>
            @endif
        </div>
        @endif
        <nav>
            <a href="{{ route('seller.dashboard') }}" class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('seller.products.index') }}" class="sidebar-link {{ request()->routeIs('seller.products.index', 'seller.products.edit') ? 'active' : '' }}">📦 My Products</a>
            <a href="{{ route('seller.products.create') }}" class="sidebar-link {{ request()->routeIs('seller.products.create') ? 'active' : '' }}">＋ Add Product</a>
            <a href="{{ route('seller.orders.index') }}" class="sidebar-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">🧾 Orders</a>
            <a href="{{ route('seller.products.index') }}" class="sidebar-link">📋 Inventory</a>
            <a href="{{ route('seller.coupons.index') }}" class="sidebar-link {{ request()->routeIs('seller.coupons.*') ? 'active' : '' }}">🎟️ Coupons</a>
            <a href="{{ route('seller.analytics.index') }}" class="sidebar-link {{ request()->routeIs('seller.analytics.*') ? 'active' : '' }}">📈 Analytics</a>
            <a href="{{ route('seller.customers.index') }}" class="sidebar-link {{ request()->routeIs('seller.customers.*') ? 'active' : '' }}">👥 Customers</a>
            <a href="{{ route('seller.orders.index', ['status' => 'shipped']) }}" class="sidebar-link">🚚 Shipping / Tracking</a>
            <a href="{{ route('seller.storefront.edit') }}" class="sidebar-link {{ request()->routeIs('seller.storefront.*') ? 'active' : '' }}">⚙ Stall Settings</a>
            <a href="{{ route('seller.kyc-status') }}" class="sidebar-link {{ request()->routeIs('seller.kyc-status') ? 'active' : '' }}">✓ KYC Status</a>
            <a href="{{ route('seller.revenue.index') }}" class="sidebar-link {{ request()->routeIs('seller.revenue.*') ? 'active' : '' }}">₹ Revenue</a>
            @if(auth()->user()->stall)
            <a href="{{ route('stalls.show', auth()->user()->stall->slug) }}" class="sidebar-link" target="_blank">🏪 View Stall</a>
            @endif
        </nav>
        <div class="mt-8 pt-4 border-t border-white/5">
            <a href="{{ route('home') }}" class="sidebar-link">← Storefront</a>
            <form method="POST" action="{{ route('seller.logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left border-0 bg-transparent cursor-pointer">Logout</button>
            </form>
        </div>
    </aside>
    <main class="seller-main">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
