@extends('seller.layout')
@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('seller.orders.index') }}" class="text-gray-400 hover:text-white text-sm">← Orders</a>
    <h1 class="text-2xl font-bold text-white mt-2">{{ $order->order_number }}</h1>
    <p class="text-gray-500 text-sm">{{ $order->user->name }} · {{ ucfirst($order->status) }} · Payment: {{ ucfirst($order->payment_status) }}</p>
</div>

@php $sellerItem = $order->items->first(); $sellerStatus = $sellerItem?->seller_status ?? 'pending'; @endphp

@if($sellerStatus === 'rejected')
<div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-sm shadow-[0_0_15px_rgba(239,68,68,0.1)]">
    <strong class="font-bold">Order Cancelled.</strong> Reason: {{ $sellerItem->seller_rejection_reason }}
</div>
@endif

<div x-data="{ showCancelModal: false }">
    <div class="glass-card p-6 mb-6 border border-white/5 shadow-2xl">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-white font-bold text-lg mb-1">Order Actions</h3>
                <p class="text-gray-400 text-sm">Current Status: <span class="text-cyan-400 font-semibold uppercase tracking-wider text-xs ml-1">{{ str_replace('_', ' ', $sellerStatus) }}</span></p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                @if($sellerStatus === 'pending' && ($order->payment_status === 'paid' || $order->payment_method === 'cod'))
                <form action="{{ route('seller.orders.accept', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 text-white border border-emerald-400/30 shadow-[0_0_15px_rgba(16,185,129,0.2)] hover:shadow-[0_0_25px_rgba(16,185,129,0.4)] transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        Accept Order
                    </button>
                </form>
                @endif
                
                @if(in_array($sellerStatus, ['accepted', 'packed', 'shipped']))
                    <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="flex gap-2">
                        @csrf @method('PATCH')
                        @if($sellerStatus === 'accepted')
                            <input type="hidden" name="status" value="packed">
                            <button type="submit" class="px-5 py-2.5 rounded-xl font-bold bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white border border-blue-400/30 shadow-[0_0_15px_rgba(59,130,246,0.2)] hover:shadow-[0_0_25px_rgba(59,130,246,0.4)] transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Mark as Packed
                            </button>
                        @elseif($sellerStatus === 'packed')
                            <input type="hidden" name="status" value="shipped">
                            <button type="submit" class="px-5 py-2.5 rounded-xl font-bold bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-400 hover:to-indigo-500 text-white border border-blue-400/30 shadow-[0_0_15px_rgba(59,130,246,0.2)] hover:shadow-[0_0_25px_rgba(59,130,246,0.4)] transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                Mark as Shipped
                            </button>
                        @elseif($sellerStatus === 'shipped')
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" class="px-5 py-2.5 rounded-xl font-bold bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-400 hover:to-green-500 text-white border border-emerald-400/30 shadow-[0_0_15px_rgba(16,185,129,0.2)] hover:shadow-[0_0_25px_rgba(16,185,129,0.4)] transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Mark as Delivered
                            </button>
                        @endif
                    </form>
                @endif

                @if($sellerStatus !== 'delivered' && $sellerStatus !== 'rejected')
                <button type="button" @click="showCancelModal = true" class="px-5 py-2.5 rounded-xl font-bold bg-gradient-to-r from-red-900 to-red-800 hover:from-red-800 hover:to-red-700 text-red-100 border border-red-500/30 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel Order
                </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Tracking Info -->
    @if($sellerStatus !== 'rejected')
    <div class="glass-card p-6 mb-6 border border-white/5">
        <h3 class="text-white font-bold mb-4">Tracking Information</h3>
        <form action="{{ route('seller.orders.tracking', $order) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf @method('PATCH')
            <input type="text" name="tracking_id" value="{{ $order->tracking_id }}" placeholder="Tracking ID" class="form-input-seller text-sm bg-slate-900/50 border-white/10" {{ in_array($sellerStatus, ['pending', 'rejected']) ? 'disabled' : '' }}>
            <input type="text" name="courier_partner" value="{{ $order->courier_partner }}" placeholder="Courier Partner" class="form-input-seller text-sm bg-slate-900/50 border-white/10" {{ in_array($sellerStatus, ['pending', 'rejected']) ? 'disabled' : '' }}>
            <input type="text" name="update_note" placeholder="Status Note for Buyer (Optional)" class="form-input-seller text-sm bg-slate-900/50 border-white/10" {{ in_array($sellerStatus, ['pending', 'rejected']) ? 'disabled' : '' }}>
            <button type="submit" class="btn-seller" {{ in_array($sellerStatus, ['pending', 'rejected']) ? 'disabled' : '' }}>Save Tracking</button>
        </form>
        @if(in_array($sellerStatus, ['pending']))
        <p class="text-xs text-amber-500 mt-2 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> You must Accept the order before adding tracking details.</p>
        @endif
    </div>
    @endif

    <!-- Cancellation Modal -->
    <div x-show="showCancelModal" style="display: none;" class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showCancelModal = false" x-transition.opacity></div>
        <div class="relative glass border border-red-500/30 w-full max-w-md p-6 rounded-2xl shadow-2xl bg-slate-900/95" x-transition.scale.origin.bottom>
            <h3 class="text-xl font-black text-white mb-2">Cancel Order</h3>
            <p class="text-sm text-gray-400 mb-6">This action cannot be undone. The buyer will be notified and any online payments will be scheduled for refund.</p>
            
            <form action="{{ route('seller.orders.cancel', $order) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1 font-medium">Reason for cancellation <span class="text-red-400">*</span></label>
                        <select name="cancellation_reason" required class="form-input-seller w-full text-sm bg-slate-950 border border-white/10 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50">
                            <option value="">Select a reason...</option>
                            <option value="Out of stock">Out of stock</option>
                            <option value="Cannot ship to buyer location">Cannot ship to buyer location</option>
                            <option value="Pricing error">Pricing error</option>
                            <option value="Damaged inventory">Damaged inventory</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-300 mb-1 font-medium">Additional Notes (Optional)</label>
                        <textarea name="notes" rows="2" class="form-input-seller w-full text-sm bg-slate-950 border border-white/10 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50" placeholder="E.g. Expecting new stock next week."></textarea>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="showCancelModal = false" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-400 hover:text-white hover:bg-white/5 transition-colors">Go Back</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 text-white transition-all shadow-[0_0_15px_rgba(239,68,68,0.3)] hover:shadow-[0_0_25px_rgba(239,68,68,0.5)] border border-red-400/30">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="glass-card overflow-hidden">
    <div class="p-4 border-b border-white/5"><h3 class="text-white font-semibold">Your items in this order</h3></div>
    @foreach($order->items as $item)
    <div class="p-4 flex gap-4 border-b border-white/5">
        <img src="{{ $item->product_image ?? $item->product?->display_image }}" class="w-14 h-18 object-cover rounded-lg" alt="">
        <div class="flex-1">
            <p class="text-white font-medium">{{ $item->product_name }}</p>
            <p class="text-gray-500 text-xs">Qty {{ $item->quantity }} @if($item->size)· {{ $item->size }} @endif</p>
            @if($item->gst_amount)
            <p class="text-gray-600 text-xs mt-1">GST ({{ $item->gst_percentage }}%): ₹{{ number_format($item->gst_amount) }}</p>
            @endif
        </div>
        <p class="text-amber-300 font-bold">₹{{ number_format($item->total) }}</p>
    </div>
    @endforeach
    <div class="p-4 text-right">
        <p class="text-gray-400 text-sm">Stall subtotal</p>
        <p class="text-xl font-bold text-amber-300">₹{{ number_format($order->items->sum('total')) }}</p>
    </div>
</div>

@if(!empty($order->tracking_updates))
<div class="glass-card p-5 mt-6">
    <h3 class="text-white font-semibold mb-3">Tracking History</h3>
    <ul class="space-y-2 text-sm text-gray-400">
        @foreach(array_reverse($order->tracking_updates) as $update)
        <li>• {{ $update['message'] ?? '' }}</li>
        @endforeach
    </ul>
</div>
@endif
@endsection
