@extends('layouts.app')
@section('title', 'Application Status - IMA MARKET')

@push('styles')
<style>
    .pending-hero {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        position: relative;
        overflow: hidden;
    }
    .pending-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 50% 0%, rgba(251,191,36,0.12) 0%, transparent 60%),
            radial-gradient(ellipse 40% 30% at 80% 80%, rgba(0,212,255,0.08) 0%, transparent 50%);
        pointer-events: none;
    }
    .pending-card {
        position: relative;
        max-width: 560px;
        width: 100%;
        background: rgba(15,22,35,0.75);
        backdrop-filter: blur(32px);
        -webkit-backdrop-filter: blur(32px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 24px;
        padding: 2.5rem 2rem;
        box-shadow: 0 25px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.06);
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }
    .status-pill.pending {
        background: rgba(251,191,36,0.15);
        border: 1px solid rgba(251,191,36,0.35);
        color: #fbbf24;
    }
    .status-pill.rejected {
        background: rgba(239,68,68,0.15);
        border: 1px solid rgba(239,68,68,0.35);
        color: #f87171;
    }
    .status-pill.approved {
        background: rgba(16,185,129,0.15);
        border: 1px solid rgba(16,185,129,0.35);
        color: #34d399;
    }
    .check-ring {
        width: 88px;
        height: 88px;
        margin: 0 auto 1.5rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .check-ring.pending {
        background: rgba(251,191,36,0.12);
        border: 2px solid rgba(251,191,36,0.3);
        animation: pulse-ring 2.5s ease-in-out infinite;
    }
    .check-ring.success {
        background: rgba(16,185,129,0.15);
        border: 2px solid rgba(16,185,129,0.4);
    }
    .check-ring.rejected {
        background: rgba(239,68,68,0.12);
        border: 2px solid rgba(239,68,68,0.35);
    }
    @keyframes pulse-ring {
        0%, 100% { box-shadow: 0 0 0 0 rgba(251,191,36,0.25); }
        50% { box-shadow: 0 0 0 16px rgba(251,191,36,0); }
    }
    @keyframes check-draw {
        0% { stroke-dashoffset: 48; }
        100% { stroke-dashoffset: 0; }
    }
    .icon-check path {
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: check-draw 0.8s ease forwards 0.3s;
    }
    .timeline-step {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.65rem 0;
        font-size: 0.875rem;
        color: #94a3b8;
    }
    .timeline-step.done { color: #34d399; }
    .timeline-step.active { color: #fbbf24; }
    .btn-pending-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-pending-primary:hover { transform: translateY(-1px); }
    .btn-pending-gold {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: #000;
        box-shadow: 0 8px 24px rgba(251,191,36,0.25);
    }
    .btn-pending-outline {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.12);
        color: #e2e8f0;
    }
</style>
@endpush

@section('content')
<div class="pending-hero">
    <div class="pending-card text-center">
        @if($stall && $stall->status === 'rejected')
            <div class="check-ring rejected">
                <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <span class="status-pill rejected">Application Rejected</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white mt-4 font-display">Application Not Approved</h1>
            <p class="text-gray-400 mt-3 text-sm leading-relaxed">
                Stall: <strong class="text-white">{{ $stall->name }}</strong><br>
                You cannot access the seller dashboard until your application is approved.
            </p>
            @if($stall->rejection_reason)
            <div class="mt-5 text-left text-sm text-red-200 bg-red-500/10 border border-red-500/25 rounded-xl p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-red-400 mb-2">Rejection reason</p>
                {{ $stall->rejection_reason }}
            </div>
            @endif
            <div class="flex flex-col gap-3 mt-8">
                <a href="{{ route('seller.apply') }}" class="btn-pending-primary btn-pending-gold">Reapply with Updated Documents</a>
                <a href="{{ route('home') }}" class="btn-pending-primary btn-pending-outline">Back to Homepage</a>
            </div>

        @elseif($stall && $stall->status === 'approved' && $stall->verified)
            <div class="check-ring success">
                <svg class="w-10 h-10 text-emerald-400 icon-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <span class="status-pill approved">Approved</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white mt-4 font-display">Stall Approved!</h1>
            <p class="text-gray-400 mt-3 text-sm">Your seller dashboard is ready. Start listing products and managing orders.</p>
            <a href="{{ route('seller.dashboard') }}" class="btn-pending-primary btn-pending-gold mt-8">Go to Seller Dashboard</a>

        @else
            <div class="check-ring pending">
                <svg class="w-10 h-10 text-amber-300 icon-check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            @if(!empty($submitted))
            <span class="status-pill pending">Just Submitted</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white mt-4 font-display">Application Submitted Successfully</h1>
            @else
            <span class="status-pill pending">Pending Review</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white mt-4 font-display">Awaiting Verification</h1>
            @endif

            <p class="text-gray-400 mt-4 text-sm leading-relaxed max-w-md mx-auto">
                Your stall verification request for
                <strong class="text-amber-300">{{ $stall?->name ?? 'your application' }}</strong>
                has been received. Our verification team is reviewing your documents.
            </p>

            <div class="mt-6 p-4 rounded-xl bg-white/5 border border-white/8 text-left">
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-2">Approval usually takes</p>
                <p class="text-white font-bold text-lg">24-48 hours</p>
                <ul class="mt-4 space-y-1.5 text-sm text-gray-400">
                    <li>✓ You will receive approval confirmation once reviewed</li>
                    <li>✓ Dashboard access after approval</li>
                </ul>
            </div>

            <div class="mt-6 text-left max-w-sm mx-auto">
                <div class="timeline-step done">
                    <span>✓</span><span>Documents uploaded</span>
                </div>
                <div class="timeline-step active">
                    <span class="animate-pulse">◉</span><span>Identity verification in progress</span>
                </div>
                <div class="timeline-step">
                    <span>○</span><span>Stall activation</span>
                </div>
            </div>

            <div class="flex flex-col gap-3 mt-8">
                <a href="{{ route('home') }}" class="btn-pending-primary btn-pending-outline">Back to Homepage</a>
                <a href="{{ route('seller.pending') }}" class="btn-pending-primary btn-pending-gold">Track Application Status</a>
            </div>
        @endif
    </div>
</div>
@endsection
