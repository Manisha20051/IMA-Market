@extends('layouts.app')
@section('title', 'Explore Stalls - IMA MARKET')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 sm:px-6">
    <div class="mb-10 text-center">
        <p class="text-xs font-bold uppercase tracking-wide text-amber-300">Digital Mall</p>
        <h1 class="text-3xl sm:text-4xl font-black text-white mt-2">Explore Independent Stalls</h1>
        <p class="text-gray-400 mt-3 max-w-2xl mx-auto">Shop from verified sellers only — each stall is a unique boutique on IMA MARKET.</p>
    </div>

    @if($categories->isNotEmpty())
    <div class="mb-8 flex flex-wrap justify-center gap-2">
        <a href="{{ url('/stalls') }}"
           class="rounded-full px-4 py-2 text-xs font-semibold transition {{ !request('category') ? 'bg-amber-500/20 text-amber-200 border border-amber-500/40' : 'border border-white/10 text-gray-400 hover:border-white/20' }}">
            All Stalls
        </a>
        @foreach($categories as $cat)
        <a href="{{ url('/stalls?category=' . urlencode($cat)) }}"
           class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request('category') === $cat ? 'bg-amber-500/20 text-amber-200 border border-amber-500/40' : 'border border-white/10 text-gray-400 hover:border-white/20' }}">
            {{ $cat }}
        </a>
        @endforeach
    </div>
    @endif

    @if($stalls->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($stalls as $stall)
            @include('components.stall-card', ['stall' => $stall])
        @endforeach
    </div>
    <div class="mt-10">{{ $stalls->links() }}</div>
    @else
    <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900 via-[#0b1120] to-slate-900 px-6 py-16 sm:px-12 sm:py-20 text-center">
        <div class="absolute inset-0 opacity-20 pointer-events-none" style="background: radial-gradient(circle at 30% 20%, rgba(251,191,36,0.25), transparent 50%), radial-gradient(circle at 70% 80%, rgba(0,212,255,0.2), transparent 45%);"></div>
        <div class="relative max-w-lg mx-auto">
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-2xl border border-amber-500/30 bg-amber-500/10 text-4xl">🏪</div>
            <h2 class="text-2xl sm:text-3xl font-black text-white">Be the First Seller on IMA MARKET</h2>
            <p class="mt-4 text-gray-400 leading-relaxed">
                The digital mall is ready for you. Launch your stall, upload products, and reach customers across India — with secure payments and verified seller badges.
            </p>
            <ul class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 text-left text-sm text-gray-300">
                <li class="rounded-xl border border-white/10 bg-white/[0.03] p-4">✓ Zero platform store — you own your brand</li>
                <li class="rounded-xl border border-white/10 bg-white/[0.03] p-4">✓ Razorpay payouts & order dashboard</li>
                <li class="rounded-xl border border-white/10 bg-white/[0.03] p-4">✓ Manual verification for trust</li>
            </ul>
            <a href="{{ url('/seller/apply') }}" class="btn-gold mt-10 inline-flex px-8 py-4 text-base">
                Become First Seller
            </a>
            <p class="mt-4 text-xs text-gray-500">Approval within 24–48 hours · status stays pending until verified</p>
        </div>
    </div>
    @endif
</div>
@endsection
