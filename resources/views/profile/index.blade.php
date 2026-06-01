@extends('layouts.app')
@section('title', 'My Profile - IMA MARKET')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-white mb-6">My Account</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Sidebar -->
        <div class="space-y-4">
            <div class="glass rounded-xl p-5 text-center" style="border: 1px solid rgba(255,255,255,0.06);">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center text-3xl font-bold text-white mx-auto mb-3">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="text-white font-semibold">{{ $user->name }}</h3>
                <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                <div class="flex justify-center gap-4 mt-3 text-sm">
                    <div class="text-center">
                        <p class="text-cyan-400 font-bold">{{ $recentOrders->count() }}</p>
                        <p class="text-gray-500">Orders</p>
                    </div>
                    <div class="text-center">
                        <p class="text-yellow-400 font-bold">{{ $wishlistCount }}</p>
                        <p class="text-gray-500">Wishlist</p>
                    </div>
                </div>
            </div>

            <nav class="glass rounded-xl overflow-hidden" style="border: 1px solid rgba(255,255,255,0.06);">
                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-cyan-400 bg-cyan-500/10 border-l-2 border-cyan-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profile
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    My Orders
                </a>
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Wishlist
                </a>
                <a href="{{ route('profile.addresses') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    Addresses
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="md:col-span-2 space-y-6">
            <!-- Edit Profile -->
            <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
                <h2 class="text-white font-semibold mb-4">Personal Information</h2>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-gray-300 text-sm mb-1 block">Full Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-input">
                        </div>
                        <div>
                            <label class="text-gray-300 text-sm mb-1 block">Phone</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" class="form-input" placeholder="98765 43210">
                        </div>
                        <div>
                            <label class="text-gray-300 text-sm mb-1 block">Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ $user->date_of_birth?->format('Y-m-d') }}" class="form-input">
                        </div>
                        <div>
                            <label class="text-gray-300 text-sm mb-1 block">Gender</label>
                            <select name="gender" class="form-input">
                                <option value="">Select</option>
                                <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ $user->gender === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary mt-4 w-auto px-8">Save Changes</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
                <h2 class="text-white font-semibold mb-4">Change Password</h2>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="space-y-3">
                        <input type="password" name="current_password" class="form-input" placeholder="Current Password">
                        <input type="password" name="password" class="form-input" placeholder="New Password (min 8 chars)">
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm New Password">
                    </div>
                    <button type="submit" class="btn-primary mt-4 w-auto px-8">Update Password</button>
                </form>
            </div>

            <!-- Recent Orders -->
            @if($recentOrders->isNotEmpty())
            <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-white font-semibold">Recent Orders</h2>
                    <a href="{{ route('orders.index') }}" class="text-cyan-400 text-sm hover:underline">View All</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentOrders as $order)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
                        <div>
                            <p class="text-white text-sm font-medium">{{ $order->order_number }}</p>
                            <p class="text-gray-400 text-xs">{{ $order->created_at->format('d M Y') }} • {{ $order->items->count() }} items</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-cyan-400 text-sm font-bold">₹{{ number_format($order->total_amount) }}</span>
                            <a href="{{ route('orders.show', $order->order_number) }}" class="text-xs text-gray-400 hover:text-white">Track →</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.form-input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; border-radius: 8px; padding: 0.75rem 1rem; width: 100%; transition: all 0.2s; }
.form-input:focus { outline: none; border-color: #00d4ff; }
.form-input::placeholder { color: #64748b; }
select.form-input option { background: #1e293b; }
.btn-primary { background: linear-gradient(135deg, #00d4ff, #0066ff); color: #000; font-weight: 600; padding: 0.75rem 2rem; border-radius: 8px; border: none; cursor: pointer; transition: all 0.3s; }
</style>
@endsection
