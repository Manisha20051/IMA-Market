@extends('admin.layout')
@section('title', 'Review Stall')

@section('content')
<div class="mb-6">
    <a href="{{ $stall->status === 'approved' ? route('super-admin.verified-sellers.index') : route('super-admin.seller-applications.index') }}" class="text-gray-400 hover:text-white text-sm">← Sellers</a>
    <h1 class="text-2xl font-bold text-white mt-2">{{ $stall->name }}</h1>
    <p class="text-gray-500 text-sm">{{ $stall->category }} · {{ ucfirst($stall->status) }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="glass-card p-5">
        <h3 class="text-white font-semibold mb-4">Seller Details</h3>
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Owner</dt><dd class="text-white">{{ $stall->owner->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="text-white">{{ $stall->email }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd class="text-white">{{ $stall->phone }}</dd></div>
            <div><dt class="text-gray-500 mb-1">Address</dt><dd class="text-white">{{ $stall->address }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Products</dt><dd class="text-white">{{ $stall->products->count() }}</dd></div>
        </dl>
    </div>

    <div class="glass-card p-5">
        <h3 class="text-white font-semibold mb-4">Verification Documents</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <p class="text-xs text-gray-500 mb-2">Aadhaar Front</p>
                <a href="{{ route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_front']) }}" target="_blank">
                    <img src="{{ route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_front']) }}" alt="Aadhaar front" class="rounded-lg border border-white/10 w-full aspect-[4/3] object-cover">
                </a>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-2">Aadhaar Back</p>
                <a href="{{ route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_back']) }}" target="_blank">
                    <img src="{{ route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_back']) }}" alt="Aadhaar back" class="rounded-lg border border-white/10 w-full aspect-[4/3] object-cover">
                </a>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-2">Shop / Selfie</p>
                <a href="{{ route('super-admin.seller-applications.documents.show', [$stall, 'shop_photo']) }}" target="_blank">
                    <img src="{{ route('super-admin.seller-applications.documents.show', [$stall, 'shop_photo']) }}" alt="Shop photo" class="rounded-lg border border-white/10 w-full aspect-[4/3] object-cover">
                </a>
            </div>
        </div>
    </div>
</div>

@if($stall->status === 'pending')
<div class="glass-card p-4 mb-6 border-amber-500/20">
    <p class="text-amber-300 text-sm font-semibold">Pending review</p>
    <p class="text-gray-500 text-xs mt-1">Submitted {{ $stall->created_at->format('M d, Y \a\t g:i A') }} ({{ $stall->created_at->diffForHumans() }})</p>
</div>
<div class="flex flex-wrap gap-4">
    <form action="{{ route('super-admin.seller-applications.approve', $stall) }}" method="POST" onsubmit="return confirm('Approve this stall and grant seller dashboard access?')">
        @csrf
        <button type="submit" class="btn-admin">✓ APPROVE</button>
    </form>
    <form action="{{ route('super-admin.seller-applications.reject', $stall) }}" method="POST" class="flex-1 min-w-[280px] glass-card p-4">
        @csrf
        <label class="text-gray-400 text-xs block mb-2">Rejection reason *</label>
        <textarea name="rejection_reason" rows="2" class="w-full bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white text-sm mb-3" required placeholder="Documents unclear, mismatch, etc."></textarea>
        <button type="submit" class="btn-admin-outline text-red-400 border-red-500/30" onclick="return confirm('Reject this application?')">✕ REJECT</button>
    </form>
</div>
@elseif($stall->rejection_reason)
<div class="glass-card p-4 border-red-500/20">
    <p class="text-red-300 text-sm"><strong>Rejection reason:</strong> {{ $stall->rejection_reason }}</p>
</div>
@endif
@endsection
