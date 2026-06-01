@extends('layouts.app')
@section('title', 'Demo Credentials - IMA MARKET')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-display font-bold text-white mb-4">Platform Demo Credentials</h1>
        <p class="text-gray-400 text-lg">Use these credentials to explore the different roles and capabilities within IMA MARKET.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Super Admin -->
        <div class="glass-card p-8 rounded-2xl border border-emerald-500/20 shadow-[0_0_30px_rgba(16,185,129,0.05)] relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-emerald-400">Super Admin</h2>
                </div>
                
                <div class="space-y-4 mb-8 bg-slate-900/50 p-5 rounded-xl border border-white/5">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Email</span>
                        <code class="text-white font-mono text-sm bg-black/50 px-3 py-1.5 rounded-lg border border-white/10 select-all">admin@example.com</code>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Password</span>
                        <code class="text-white font-mono text-sm bg-black/50 px-3 py-1.5 rounded-lg border border-white/10 select-all">admin123</code>
                    </div>
                </div>

                <a href="{{ route('super-admin.login') }}" class="btn-primary w-full !bg-gradient-to-r !from-emerald-600 !to-emerald-500 !text-white !border-none !shadow-[0_0_15px_rgba(16,185,129,0.3)] hover:!shadow-[0_0_25px_rgba(16,185,129,0.5)]">
                    Go to Admin Login →
                </a>
            </div>
        </div>

        <!-- Sellers -->
        <div class="glass-card p-8 rounded-2xl border border-amber-500/20 shadow-[0_0_30px_rgba(245,158,11,0.05)] relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-amber-500/10 rounded-full blur-3xl group-hover:bg-amber-500/20 transition-all"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-amber-400">Verified Sellers</h2>
                </div>
                
                <p class="text-sm text-gray-400 mb-4">Password for all seller accounts is <code class="text-amber-300 font-mono bg-amber-900/30 px-1 rounded">seller123</code></p>

                <div class="space-y-3 mb-8">
                    @php
                        $sellers = [
                            ['name' => 'Digi-tronics', 'email' => 'digi@example.com', 'badge' => 'cyan'],
                            ['name' => 'Urban Wear', 'email' => 'urban@example.com', 'badge' => 'purple'],
                            ['name' => 'Glow Beauty', 'email' => 'glow@example.com', 'badge' => 'pink'],
                            ['name' => 'Sneaker Hub', 'email' => 'sneaker@example.com', 'badge' => 'orange']
                        ];
                    @endphp
                    
                    @foreach($sellers as $seller)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900/50 border border-white/5 hover:border-amber-500/30 transition-colors">
                        <div class="flex flex-col">
                            <span class="text-white font-medium text-sm">{{ $seller['name'] }}</span>
                            <code class="text-gray-400 font-mono text-xs select-all">{{ $seller['email'] }}</code>
                        </div>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('login', ['intent' => 'seller']) }}" class="btn-primary w-full !bg-gradient-to-r !from-amber-600 !to-amber-500 !text-white !border-none !shadow-[0_0_15px_rgba(245,158,11,0.3)] hover:!shadow-[0_0_25px_rgba(245,158,11,0.5)]">
                    Go to Seller Login →
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
