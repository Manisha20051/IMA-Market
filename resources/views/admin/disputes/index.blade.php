@extends('admin.layout')
@section('title', 'Disputes')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-white">Order Disputes</h1>
    <form method="GET">
        <select name="status" onchange="this.form.submit()" class="bg-gray-900 border border-white/10 text-white rounded-lg px-3 py-2 text-sm">
            <option value="">All</option>
            <option value="open" @selected(request('status') === 'open')>Open</option>
            <option value="in_review" @selected(request('status') === 'in_review')>In Review</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
        </select>
    </form>
</div>

<div class="glass-card overflow-hidden">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Stall</th>
                <th>Subject</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($disputes as $dispute)
            <tr>
                <td class="text-white">{{ $dispute->order->order_number ?? '—' }}</td>
                <td class="text-gray-400">{{ $dispute->user->name }}</td>
                <td class="text-gray-400">{{ $dispute->stall?->name ?? '—' }}</td>
                <td class="text-gray-300">{{ Str::limit($dispute->subject, 40) }}</td>
                <td><span class="badge bg-amber-500/20 text-amber-300">{{ $dispute->status }}</span></td>
                <td>
                    <form action="{{ route('super-admin.disputes.update', $dispute) }}" method="POST" class="flex gap-2 items-center">
                        @csrf @method('PATCH')
                        <select name="status" class="bg-gray-900 border border-white/10 text-white text-xs rounded px-2 py-1">
                            @foreach(['open','in_review','resolved','closed'] as $s)
                            <option value="{{ $s }}" @selected($dispute->status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="text-cyan-400 text-xs">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-gray-500 py-8">No disputes filed</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $disputes->links() }}</div>
@endsection
