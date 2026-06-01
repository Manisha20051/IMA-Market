<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IMA MARKET') - Premium Fashion & Lifestyle</title>
    <meta name="description" content="@yield('description', 'Shop premium fashion, electronics, beauty & more at IMA MARKET. India\'s premier luxury marketplace.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Vite assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --neon-cyan: #00d4ff;
            --neon-gold: #fbbf24;
            --neon-green: #10b981;
            --bg-primary: #060a12;
            --bg-secondary: #0b1120;
            --bg-card: #0f1623;
            --bg-glass: rgba(255,255,255,0.03);
            --border-color: rgba(255,255,255,0.07);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .font-display { font-family: 'Playfair Display', serif; }

        /* ── Glassmorphism ── */
        .glass {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.07);
        }

        /* ── Buttons ── */
        .btn-primary {
            background: linear-gradient(135deg, #00d4ff 0%, #0066ff 100%);
            color: #000;
            font-weight: 700;
            padding: 0.75rem 1.75rem;
            border-radius: 10px;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            letter-spacing: 0.01em;
            text-decoration: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.35);
            color: #000;
        }
        .btn-primary:active { transform: translateY(0); }

        .btn-gold {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #000;
            font-weight: 700;
            padding: 0.75rem 1.75rem;
            border-radius: 10px;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(251, 191, 36, 0.35);
            color: #000;
        }

        .btn-outline {
            background: transparent;
            color: #e2e8f0;
            font-weight: 600;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.15);
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-outline:hover {
            border-color: rgba(0,212,255,0.5);
            color: #00d4ff;
            background: rgba(0,212,255,0.05);
        }

        /* ── Product card ── */
        .product-card {
            background: linear-gradient(180deg, rgba(15,22,35,0.98), rgba(9,14,24,0.98));
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 212, 255, 0.25);
            box-shadow: 0 16px 40px rgba(0,0,0,0.5), 0 0 0 1px rgba(0,212,255,0.08);
        }

        .product-img-container {
            position: relative;
            overflow: hidden;
            aspect-ratio: 3/4;
            background: linear-gradient(135deg, #111827, #172033);
        }
        .product-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease, opacity 0.4s ease;
        }
        .product-img-container .img-hover {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .product-card:hover .img-hover { opacity: 1; }
        .product-card:hover .img-primary { opacity: 0; }
        .product-card:hover .product-img-container img { transform: scale(1.04); }

        /* ── Navbar ── */
        .navbar {
            background: rgba(6, 10, 18, 0.82);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            position: sticky;
            top: 0;
            z-index: 200;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .touch-target {
            min-height: 44px;
            min-width: 44px;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg-secondary); }
        ::-webkit-scrollbar-thumb { background: #1e3a5f; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #00d4ff; }

        /* ── Animations ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 8px rgba(0,212,255,0.3); }
            50%       { box-shadow: 0 0 22px rgba(0,212,255,0.6); }
        }
        @keyframes shimmer {
            0%   { background-position: -800px 0; }
            100% { background-position: 800px 0; }
        }
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-12px); }
        }

        .animate-fade-up   { animation: fadeInUp 0.55s ease forwards; }
        .animate-fade-in   { animation: fadeIn 0.4s ease forwards; }
        .animate-slide-down { animation: slideDown 0.25s ease forwards; }
        .animate-pulse-glow { animation: pulse-glow 2.5s infinite; }
        .animate-float      { animation: heroFloat 4s ease-in-out infinite; }

        /* ── Badges ── */
        .badge-discount {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 5px;
            letter-spacing: 0.03em;
        }
        .badge-new {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 5px;
            letter-spacing: 0.03em;
        }
        .badge-trending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #000;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 5px;
        }

        /* ── Form inputs ── */
        .form-input {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            width: 100%;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 0 3px rgba(0,212,255,0.12);
            background: rgba(0,212,255,0.03);
        }
        .form-input::placeholder { color: #4b5563; }

        /* Search bar: room for visual-search camera on the right */
        .search-bar-input {
            padding-left: 3rem !important;
            padding-right: 3.75rem !important;
            text-overflow: ellipsis;
        }
        .search-bar-camera {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            flex-shrink: 0;
        }
        @media (max-width: 767px) {
            .search-bar-input { padding-right: 3.5rem !important; }
        }

        /* ── Toast ── */
        .toast {
            position: fixed;
            top: 76px;
            right: 20px;
            z-index: 9999;
            min-width: 280px;
            max-width: 380px;
            padding: 0.9rem 1.25rem;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.875rem;
            animation: slideDown 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        .toast-success {
            background: linear-gradient(135deg, #064e3b, #065f46);
            border: 1px solid rgba(16,185,129,0.4);
            color: #a7f3d0;
        }
        .toast-error {
            background: linear-gradient(135deg, #7f1d1d, #991b1b);
            border: 1px solid rgba(239,68,68,0.4);
            color: #fecaca;
        }

        /* ── Section titles ── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, #f1f5f9 30%, #00d4ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        /* ── Gradient accent line ── */
        .gradient-line {
            height: 2px;
            background: linear-gradient(90deg, #00d4ff, #0066ff, #fbbf24);
            border-radius: 2px;
        }

        /* ── Horizontal scroll row ── */
        .scroll-row {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }
        .scroll-row::-webkit-scrollbar { height: 3px; }
        .scroll-row > * { scroll-snap-align: start; flex-shrink: 0; }

        /* ── Category pill ── */
        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            font-size: 0.8rem;
            font-weight: 500;
            color: #94a3b8;
            transition: all 0.2s;
            white-space: nowrap;
            cursor: pointer;
            text-decoration: none;
        }
        .cat-pill:hover, .cat-pill.active {
            border-color: rgba(0,212,255,0.5);
            color: #00d4ff;
            background: rgba(0,212,255,0.07);
        }

        /* ── Mega menu ── */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            width: 680px;
            background: rgba(8,14,26,0.98);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 24px 60px rgba(0,0,0,0.6);
            display: none;
            z-index: 300;
            animation: slideDown 0.2s ease;
        }
        .mega-menu-trigger:hover .mega-menu { display: block; }

        /* ── Mobile menu ── */
        .mobile-menu {
            position: fixed;
            inset: 0;
            background: rgba(6,10,18,0.98);
            z-index: 500;
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        .mobile-menu.open { transform: translateX(0); }

        /* ── Search overlay ── */
        #autocomplete-dropdown {
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
            border: 1px solid rgba(255,255,255,0.08);
        }

        /* ── Skeleton loader ── */
        .skeleton {
            background: linear-gradient(90deg, #111827 25%, #1e2d45 50%, #111827 75%);
            background-size: 800px 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }

        /* ── Promo bar ── */
        .promo-bar {
            background: linear-gradient(90deg, #0066ff, #00d4ff, #0066ff);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        /* ── Offer tag ── */
        .offer-tag {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
        }
    </style>
</head>
<body x-data="{ mobileOpen: false }">

    <!-- Promo Bar -->
    <div class="text-center py-2 text-xs font-semibold text-white tracking-wide" style="background: linear-gradient(90deg,#0066ff,#00d4ff,#0066ff); background-size:200% 100%; animation: shimmer 4s linear infinite;">
        FREE DELIVERY on orders above ₹499 &nbsp;|&nbsp; Use code <span class="font-black bg-white/20 px-1.5 py-0.5 rounded">WELCOME10</span> for 10% off &nbsp;|&nbsp; 7-Day Easy Returns
    </div>

    <!-- Navbar -->
    <nav class="navbar" id="main-navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center h-16 gap-3">
                <button type="button" class="touch-target -ml-2 flex items-center justify-center rounded-lg text-gray-300 hover:text-white md:hidden" @click="mobileOpen = true" aria-label="Open menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2">
                    <span class="font-display text-xl font-bold tracking-wider sm:text-2xl">
                        <span style="background: linear-gradient(135deg, #00d4ff, #0066ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">IMA</span>
                        <span class="text-white"> MARKET</span>
                    </span>
                </a>

                <!-- Search Bar (Desktop) -->
                <div class="hidden md:flex flex-1 max-w-xl mx-8 relative" id="search-container">
                    <form action="{{ route('search') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="q"
                                value="{{ request('q') }}"
                                placeholder="Search products, brands..."
                                class="form-input search-bar-input py-3 rounded-xl"
                                id="search-input"
                                autocomplete="off">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <button type="button" id="visual-search-btn-desktop"
                                    onclick="openVisualSearch()"
                                    title="Search by image"
                                    class="search-bar-camera p-1.5 rounded-lg transition-all hover:scale-110"
                                    style="color:#00d4ff; background:rgba(0,212,255,0.1);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                    <!-- Autocomplete Dropdown -->
                    <div id="autocomplete-dropdown" class="absolute top-full left-0 right-0 mt-2 glass rounded-xl hidden z-50 overflow-hidden shadow-2xl"></div>
                </div>

                <!-- Nav Items -->
                <div class="ml-auto flex items-center gap-2 sm:gap-4">
                    <!-- Platform Access -->
                    <div class="relative group hidden md:block">
                        <button class="flex items-center gap-1 p-2 text-sm font-semibold text-gray-300 hover:text-cyan-400 transition-colors">
                            Platform Access
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute right-0 top-full mt-1 w-56 glass rounded-xl py-2 hidden group-hover:block z-[999] shadow-2xl transition-all duration-300 ease-in-out">
                            @if(request()->is('seller/*') || request()->is('super-admin/*'))
                            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Buyer Portal
                            </a>
                            @endif
                            
                            @if(auth('seller')->check())
                            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-amber-300 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Seller Dashboard
                            </a>
                            @elseif(auth()->check() && auth()->user()->stall && auth()->user()->stall->status === \App\Models\Stall::STATUS_PENDING)
                            <a href="{{ route('seller.pending') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-amber-300 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Stall Application Status
                            </a>
                            @elseif(auth()->check())
                            <a href="{{ route('seller.apply') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-amber-300 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Open Your Stall
                            </a>
                            @else
                            <a href="{{ route('seller.login') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-amber-300 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Open Your Stall
                            </a>
                            @endif

                            @if(auth()->check() && auth()->user()->isSuperAdmin())
                            <hr class="border-white/10 my-1">
                            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-emerald-400 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                                Platform Console
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- Wishlist -->
                    @auth
                    <a href="{{ route('wishlist.index') }}" class="relative p-2 text-gray-400 hover:text-cyan-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </a>
                    @endauth

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-400 hover:text-cyan-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @php
                            $cartCount = \App\Models\Cart::when(auth()->check(), fn($q) => $q->where('user_id', auth()->id()), fn($q) => $q->where('session_id', session()->getId()))->where('saved_for_later', false)->sum('quantity');
                        @endphp
                        @if($cartCount > 0)
                        <span class="cart-count absolute -top-1 -right-1 bg-cyan-500 text-black text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <!-- User Menu -->
                    @auth
                    <div class="relative group">
                        <button class="flex items-center gap-2 p-2 text-gray-300 hover:text-white transition-colors">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center text-sm font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:block text-sm">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute right-0 top-full mt-1 w-56 glass rounded-xl py-2 hidden group-hover:block z-50 shadow-2xl">
                            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                My Profile
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                My Orders
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:text-white hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                Wishlist
                            </a>
                            @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-amber-300 hover:bg-white/5 transition-colors">
                                Seller Dashboard
                            </a>
                            @elseif(auth()->user()->ownedStall && in_array(auth()->user()->ownedStall->status, ['pending', 'rejected']))
                            <a href="{{ route('seller.pending') }}" class="flex items-center gap-3 px-4 py-2 text-sm {{ auth()->user()->ownedStall->status === 'rejected' ? 'text-red-300' : 'text-amber-300' }} hover:bg-white/5 transition-colors">
                                {{ auth()->user()->ownedStall->status === 'rejected' ? 'Application Rejected' : 'Stall Application' }}
                            </a>
                            @endif
                            @if(auth()->user()->isSuperAdmin())
                            <hr class="border-white/10 my-1">
                            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-cyan-400 hover:bg-white/5 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </a>
                            @endif
                            <hr class="border-white/10 my-1">
                            <form action="{{ route('logout') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 w-full px-4 py-2 text-sm text-red-400 hover:bg-white/5 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white transition-colors px-3 py-2">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-4">Sign Up</a>
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Search Bar (Mobile) -->
            <div class="pb-3 md:hidden" id="mobile-search-container">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search IMA MARKET"
                           class="form-input search-bar-input mobile-search-input h-11" autocomplete="off">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <button type="button"
                            onclick="openVisualSearch()"
                            title="Search by image"
                            class="search-bar-camera p-1.5 rounded-lg"
                            style="color:#00d4ff; background:rgba(0,212,255,0.1);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </form>
                <div class="mobile-autocomplete-dropdown glass mt-2 hidden overflow-hidden rounded-xl"></div>
            </div>

            <!-- Category nav (desktop) -->
            <div class="hidden md:flex items-center gap-6 pb-3 border-t border-white/5 pt-2">
                <a href="{{ route('products.category', 'fashion') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Fashion</a>
                <a href="{{ route('products.category', 'footwear') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Footwear</a>
                <a href="{{ route('products.index', ['gender' => 'men']) }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Men</a>
                <a href="{{ route('products.index', ['gender' => 'women']) }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Women</a>
                <a href="{{ route('products.category', 'electronics') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Electronics</a>
                <a href="{{ route('products.category', 'beauty') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Beauty</a>
                <a href="{{ route('products.category', 'shoes') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Shoes</a>
                <a href="{{ route('products.category', 'watches') }}" class="text-sm text-gray-400 hover:text-cyan-400 transition-colors">Watches</a>
                <a href="{{ url('/stalls') }}" class="text-sm text-gray-400 hover:text-amber-400 transition-colors">Stalls</a>
                <a href="{{ url('/seller/apply') }}" class="text-sm font-semibold text-amber-300 hover:text-amber-200 transition-colors">Sell on IMA</a>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" :class="{ 'open': mobileOpen }" @keydown.escape.window="mobileOpen = false">
        <div class="flex items-center justify-between border-b border-white/10 px-4 py-4">
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold"><span class="text-cyan-300">IMA</span> MARKET</a>
            <button type="button" class="touch-target rounded-lg text-gray-300" @click="mobileOpen = false" aria-label="Close menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="space-y-1 px-4 py-5">
            <a href="{{ route('products.index') }}" class="block rounded-xl px-4 py-3 text-gray-200 hover:bg-white/5">All Products</a>
            <a href="{{ url('/stalls') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Stalls</a>
            @if(auth('seller')->check())
                <a href="{{ route('seller.dashboard') }}" class="block rounded-xl px-4 py-3 text-amber-300 hover:bg-white/5">Seller Dashboard</a>
            @elseif(auth()->check() && auth()->user()->stall && auth()->user()->stall->status === \App\Models\Stall::STATUS_PENDING)
                <a href="{{ route('seller.pending') }}" class="block rounded-xl px-4 py-3 text-amber-300 hover:bg-white/5">Stall Application Status</a>
            @elseif(auth()->check())
                <a href="{{ route('seller.apply') }}" class="block rounded-xl px-4 py-3 text-amber-300 hover:bg-white/5">Open Your Stall</a>
            @else
                <a href="{{ route('seller.login') }}" class="block rounded-xl px-4 py-3 text-amber-300 hover:bg-white/5">Open Your Stall</a>
            @endif
            <a href="{{ route('products.category', 'fashion') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Fashion</a>
            <a href="{{ route('products.category', 'footwear') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Footwear</a>
            <a href="{{ route('products.index', ['gender' => 'men']) }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Men</a>
            <a href="{{ route('products.index', ['gender' => 'women']) }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Women</a>
            <a href="{{ route('products.category', 'electronics') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Electronics</a>
            <a href="{{ route('products.category', 'beauty') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Beauty</a>
            <a href="{{ route('products.category', 'shoes') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Shoes</a>
            <a href="{{ route('products.category', 'watches') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Watches</a>
            @auth
                <a href="{{ route('orders.index') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Orders</a>
                <a href="{{ route('wishlist.index') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Wishlist</a>
            @else
                <a href="{{ route('login') }}" class="block rounded-xl px-4 py-3 text-gray-300 hover:bg-white/5">Login</a>
                <a href="{{ route('register') }}" class="mt-3 block rounded-xl bg-cyan-400 px-4 py-3 text-center font-bold text-slate-950">Create Account</a>
            @endauth
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="toast toast-success" id="flash-toast">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="toast toast-error" id="flash-toast">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            {{ session('error') }}
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-white/10 bg-slate-950/95 px-2 py-2 backdrop-blur md:hidden">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 text-[11px] text-gray-400 hover:text-cyan-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V10.5z"/></svg>
            Home
        </a>
        <a href="{{ route('products.index') }}" class="flex flex-col items-center gap-1 text-[11px] text-gray-400 hover:text-cyan-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7H4m16 0l-1 13H5L4 7m16 0l-3-4H7L4 7"/></svg>
            Shop
        </a>
        <a href="{{ route('search') }}?q=trending" class="flex flex-col items-center gap-1 text-[11px] text-gray-400 hover:text-cyan-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2M10.8 18a7.2 7.2 0 100-14.4 7.2 7.2 0 000 14.4z"/></svg>
            Search
        </a>
        <a href="{{ route('cart.index') }}" class="flex flex-col items-center gap-1 text-[11px] text-gray-400 hover:text-cyan-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            Cart
        </a>
    </nav>

    <!-- Platform Quick Access -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-16 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Buyer Card -->
            <a href="{{ route('home') }}" class="glass p-6 rounded-2xl border border-white/10 hover:border-cyan-500/50 transition-all group flex items-start gap-4 cursor-pointer">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/10 flex flex-shrink-0 items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-1">Shop as Buyer</h3>
                    <p class="text-gray-400 text-sm">Discover premium products from verified sellers.</p>
                </div>
            </a>
            
            <!-- Seller Card -->
            <a href="{{ auth()->check() ? (auth()->user()->isSeller() ? route('seller.dashboard') : route('seller.apply')) : route('login', ['intent' => 'seller']) }}" class="glass p-6 rounded-2xl border border-white/10 hover:border-amber-500/50 transition-all group flex items-start gap-4 cursor-pointer">
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 flex flex-shrink-0 items-center justify-center text-amber-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-1">{{ (auth()->check() && auth()->user()->isSeller()) ? 'Seller Dashboard' : 'Sell on IMA' }}</h3>
                    <p class="text-gray-400 text-sm">Open your digital stall and reach millions.</p>
                </div>
            </a>

            <!-- Admin Card -->
            <a href="{{ route('super-admin.dashboard') }}" class="glass p-6 rounded-2xl border border-white/10 hover:border-emerald-500/50 transition-all group flex items-start gap-4 cursor-pointer">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex flex-shrink-0 items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-1">Platform Console</h3>
                    <p class="text-gray-400 text-sm">Authorized personnel and admins only.</p>
                </div>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #0a0f1a; border-top: 1px solid rgba(255,255,255,0.06);" class="mt-8 pb-20 md:pb-0">
        <div class="max-w-7xl mx-auto px-4 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <!-- Brand -->
                <div class="lg:col-span-2">
                    <div class="font-display text-3xl font-bold mb-4">
                        <span style="background: linear-gradient(135deg, #00d4ff, #0066ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">IMA</span>
                        <span class="text-white"> MARKET</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        India's premium fashion & lifestyle marketplace. Discover curated collections from top brands with guaranteed authenticity.
                    </p>
                    <div class="flex gap-3">
                        <div class="glass p-3 rounded-lg hover:border-cyan-500/50 transition-colors cursor-pointer">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <div class="glass p-3 rounded-lg hover:border-cyan-500/50 transition-colors cursor-pointer">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </div>
                        <div class="glass p-3 rounded-lg hover:border-cyan-500/50 transition-colors cursor-pointer">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Shop</h3>
                    <ul class="space-y-2">
                        @foreach(['Men', 'Women', 'Kids', 'Electronics', 'Beauty', 'Sports'] as $link)
                        <li><a href="{{ route('products.index') }}?gender={{ strtolower($link) }}" class="text-gray-400 hover:text-cyan-400 text-sm transition-colors">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Account</h3>
                    <ul class="space-y-2">
                        @foreach([['Profile', route('profile.index')], ['Orders', route('orders.index')], ['Wishlist', route('wishlist.index')], ['Addresses', route('profile.addresses')]] as [$label, $href])
                        <li><a href="{{ $href }}" class="text-gray-400 hover:text-cyan-400 text-sm transition-colors">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Help</h3>
                    <ul class="space-y-2">
                        @foreach(['Contact Us', 'Shipping Policy', 'Return Policy', 'Privacy Policy', 'Terms of Service'] as $link)
                        <li><a href="#" class="text-gray-400 hover:text-cyan-400 text-sm transition-colors">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="gradient-line my-8"></div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-gray-500 text-sm">© {{ date('Y') }} IMA MARKET. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <img src="https://images.pexels.com/photos/6980575/pexels-photo-6980575.jpeg?w=40&h=25&fit=crop" alt="Visa" class="h-6 rounded opacity-60">
                    <span class="text-gray-600 text-xs">Visa</span>
                    <span class="text-gray-600 text-xs">Mastercard</span>
                    <span class="text-gray-600 text-xs">UPI</span>
                    <span class="text-gray-600 text-xs">COD</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Auto-dismiss flash toast
        setTimeout(() => {
            const toast = document.getElementById('flash-toast');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s';
                setTimeout(() => toast.remove(), 500);
            }
        }, 4000);

        // Search autocomplete with keyboard navigation.
        function setupAutocomplete(input, dropdown, container) {
            if (!input || !dropdown) return;

            let timeout;
            let activeIndex = -1;

            input.addEventListener('input', function() {
                clearTimeout(timeout);
                const query = this.value.trim();
                activeIndex = -1;

                if (query.length < 2) {
                    dropdown.classList.add('hidden');
                    return;
                }

                timeout = setTimeout(() => {
                    fetch(`/search/autocomplete?q=${encodeURIComponent(query)}`)
                        .then(r => r.json())
                        .then(data => renderAutocomplete(dropdown, data));
                }, 250);
            });

            input.addEventListener('keydown', function(event) {
                const items = dropdown.querySelectorAll('[data-autocomplete-item]');
                if (dropdown.classList.contains('hidden') || !items.length) return;

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    activeIndex = (activeIndex + 1) % items.length;
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    activeIndex = (activeIndex - 1 + items.length) % items.length;
                } else if (event.key === 'Enter' && activeIndex >= 0) {
                    event.preventDefault();
                    window.location.href = items[activeIndex].href;
                    return;
                } else if (event.key === 'Escape') {
                    dropdown.classList.add('hidden');
                    return;
                } else {
                    return;
                }

                items.forEach((item, index) => item.classList.toggle('bg-white/10', index === activeIndex));
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest(container)) {
                    dropdown.classList.add('hidden');
                }
            });
        }

        setupAutocomplete(
            document.getElementById('search-input'),
            document.getElementById('autocomplete-dropdown'),
            '#search-container'
        );
        setupAutocomplete(
            document.querySelector('.mobile-search-input'),
            document.querySelector('.mobile-autocomplete-dropdown'),
            '#mobile-search-container'
        );

        function renderAutocomplete(dropdown, data) {
            let html = '';
            if (data.products && data.products.length > 0) {
                html += '<div class="p-2"><p class="text-xs text-gray-500 px-2 mb-1 uppercase tracking-wider">Products</p>';
                data.products.forEach(p => {
                    html += `<a data-autocomplete-item href="${p.url}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/5 transition-colors">
                        <img src="${p.thumbnail}" class="w-10 h-10 rounded-lg object-cover" onerror="this.src='https://via.placeholder.com/40'">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-white truncate">${p.name}</p>
                            <p class="text-xs text-gray-400">${p.brand || ''}</p>
                        </div>
                        <span class="text-cyan-400 text-sm font-semibold">₹${Math.round(p.price)}</span>
                    </a>`;
                });
                html += '</div>';
            }
            if (data.categories && data.categories.length > 0) {
                html += '<div class="px-2 pb-2 border-t border-white/5 pt-2"><p class="text-xs text-gray-500 px-2 mb-1 uppercase tracking-wider">Categories</p>';
                data.categories.forEach(c => {
                    html += `<a data-autocomplete-item href="${c.url}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-white/5 transition-colors">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span class="text-sm text-gray-300">${c.name}</span>
                    </a>`;
                });
                html += '</div>';
            }
            if (html) {
                dropdown.innerHTML = html;
                dropdown.classList.remove('hidden');
            } else {
                dropdown.innerHTML = '<div class="p-4 text-sm text-gray-400">No matching products found</div>';
                dropdown.classList.remove('hidden');
            }
        }

        // Wishlist toggle
        function toggleWishlist(btn, productId) {
            fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(r => r.json())
            .then(data => {
                const icon = btn.querySelector('svg');
                if (data.wishlisted) {
                    icon.setAttribute('fill', '#ef4444');
                    icon.setAttribute('stroke', '#ef4444');
                } else {
                    icon.setAttribute('fill', 'none');
                    icon.setAttribute('stroke', 'currentColor');
                }
            })
            .catch(() => window.location.href = '/login');
        }

        // Add to cart
        function addToCart(productId, quantity = 1) {
            const form = new FormData();
            form.append('product_id', productId);
            form.append('quantity', quantity);

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: form
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('Product added to cart!', 'success');
                    // Update cart count in navbar
                    const cartBadge = document.querySelector('.cart-count');
                    if (cartBadge) cartBadge.textContent = data.cart_count;
                }
            });
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    </script>

    {{-- ── Visual Search Modal + JS ── --}}
    @include('components.visual-search-modal')
    @include('components.visual-search-js')

</body>
</html>
