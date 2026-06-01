@extends('admin.layout')
@section('title', 'Security Logs')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white">Security Logs</h1>
        <p class="text-gray-500 text-sm mt-1">Portal sign-in and seller verification activity</p>
    </div>
    <form method="GET">
        <select name="event" onchange="this.form.submit()" class="bg-gray-900 border border-white/10 text-white rounded-lg px-3 py-2 text-sm">
            <option value="">All events</option>
            @foreach($events as $event)
                <option value="{{ $event }}" @selected(request('event') === $event)>{{ str_replace('_', ' ', ucfirst($event)) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="glass-card overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr><th>Time</th><th>Event</th><th>Actor</th><th>IP Address</th><th>Details</th></tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
            <tr>
                <td class="text-gray-400 whitespace-nowrap">{{ $log->created_at->format('M d, Y H:i') }}</td>
                <td class="text-cyan-300 font-medium">{{ str_replace('_', ' ', ucfirst($log->event)) }}</td>
                <td class="text-white">{{ $log->user?->email ?? 'Unauthenticated' }}</td>
                <td class="text-gray-400">{{ $log->ip_address ?? '-' }}</td>
                <td class="text-gray-400 text-xs">{{ $log->context ? json_encode($log->context) : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-10 text-center text-gray-500">No security events recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $logs->links() }}</div>
@endsection
