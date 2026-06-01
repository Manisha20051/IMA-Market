@extends('admin.layout')
@section('title', !empty($verifiedOnly) ? 'Verified Sellers' : 'Seller Applications')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white">{{ !empty($verifiedOnly) ? 'Verified Sellers' : 'Seller Applications' }}</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $pendingCount }} pending · {{ !empty($verifiedOnly) ? 'Approved stalls with seller dashboard access' : 'Review applications before granting dashboard access' }}</p>
    </div>
    @if(empty($verifiedOnly))
    <form method="GET" class="flex gap-2">
        <select name="status" onchange="this.form.submit()" class="bg-gray-900 border border-white/10 text-white rounded-lg px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
        </select>
    </form>
    @endif
</div>

<div class="glass-card overflow-hidden">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Stall</th>
                <th>Seller</th>
                <th>Contact</th>
                <th>Category</th>
                <th>Documents</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stalls as $stall)
            <tr>
                <td class="text-white font-medium">{{ $stall->name }}</td>
                <td>
                    <p class="text-white text-sm">{{ $stall->owner?->name ?? '—' }}</p>
                    <p class="text-gray-500 text-xs">{{ $stall->email }}</p>
                </td>
                <td class="text-gray-400 text-sm">
                    <p>{{ $stall->phone }}</p>
                </td>
                <td class="text-gray-400 text-sm">{{ $stall->category }}</td>
                <td>
                    <div class="flex gap-1">
                        @if($stall->aadhaar_front_url)
                        <img src="{{ route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_front']) }}" alt="Aadhaar front" class="w-10 h-10 rounded object-cover border border-white/10" title="Aadhaar front">
                        @endif
                        @if($stall->shop_photo_url)
                        <img src="{{ route('super-admin.seller-applications.documents.show', [$stall, 'shop_photo']) }}" alt="Shop" class="w-10 h-10 rounded object-cover border border-white/10" title="Shop photo">
                        @endif
                    </div>
                </td>
                <td>
                    @php
                        $colors = ['pending' => 'bg-amber-500/20 text-amber-300', 'approved' => 'bg-emerald-500/20 text-emerald-300', 'rejected' => 'bg-red-500/20 text-red-300'];
                    @endphp
                    <span class="badge {{ $colors[$stall->status] ?? '' }}">{{ strtoupper($stall->status) }}</span>
                </td>
                <td class="text-gray-500 text-xs whitespace-nowrap">
                    {{ $stall->created_at->format('M d, Y') }}<br>
                    <span class="text-gray-600">{{ $stall->created_at->diffForHumans() }}</span>
                </td>
                <td class="whitespace-nowrap">
                    <a href="{{ route($stall->status === 'approved' ? 'super-admin.verified-sellers.show' : 'super-admin.seller-applications.show', $stall) }}" class="text-cyan-400 text-sm hover:underline font-medium">{{ $stall->status === 'pending' ? 'Review' : 'View' }} →</a>
                    @if($stall->status === 'pending')
                    <form action="{{ route('super-admin.seller-applications.approve', $stall) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Approve this seller?')">
                        @csrf
                        <button type="submit" class="text-emerald-400 text-xs font-bold hover:underline">APPROVE</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-gray-500 py-12">No stall applications yet. Applications appear here when sellers submit “Open Your Stall”.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $stalls->links() }}</div>
@endsection
