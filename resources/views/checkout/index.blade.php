@extends('layouts.app')

@section('title', 'Checkout - IMA MARKET')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-white mb-8">Checkout</h1>

    <form action="{{ route('checkout.place-order') }}" method="POST" id="checkout-form">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            <!-- Left: Delivery & Payment -->
            <div class="lg:col-span-3 space-y-6">

                <!-- Delivery Address -->
                <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
                    <h2 class="text-white font-bold mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-cyan-500 text-black rounded-full flex items-center justify-center text-sm font-bold">1</span>
                        Delivery Address
                    </h2>

                    @if($addresses->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                        @foreach($addresses as $address)
                        <label class="cursor-pointer">
                            <input type="radio" name="address_id" value="{{ $address->id }}" class="sr-only" {{ $address->is_default ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 transition-all address-card {{ $address->is_default ? 'border-cyan-500 bg-cyan-500/10' : 'border-white/10 hover:border-cyan-500/50' }}">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-white font-medium text-sm">{{ $address->name }}</p>
                                        <p class="text-gray-400 text-xs mt-1">{{ $address->phone }}</p>
                                        <p class="text-gray-400 text-xs mt-1 leading-relaxed">{{ $address->full_address }}</p>
                                    </div>
                                    <span class="glass px-2 py-1 rounded text-xs text-gray-400 capitalize" style="border: 1px solid rgba(255,255,255,0.1);">{{ $address->type }}</span>
                                </div>
                                @if($address->is_default)
                                <span class="text-cyan-400 text-xs mt-2 block">Default</span>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @endif

                    <!-- New Address Toggle -->
                    <button type="button" onclick="toggleNewAddress()" class="text-cyan-400 text-sm hover:underline flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add New Address
                    </button>

                    <div id="new-address-form" class="{{ $addresses->isEmpty() ? '' : 'hidden' }} mt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="new_address[name]" placeholder="Full Name *" class="form-input">
                            <input type="text" name="new_address[phone]" placeholder="Phone Number *" class="form-input">
                            <input type="text" name="new_address[address_line1]" placeholder="Address Line 1 *" class="form-input md:col-span-2">
                            <input type="text" name="new_address[address_line2]" placeholder="Landmark (optional)" class="form-input md:col-span-2">
                            <input type="text" name="new_address[city]" placeholder="City *" class="form-input">
                            <input type="text" name="new_address[state]" placeholder="State *" class="form-input">
                            <input type="text" name="new_address[pincode]" placeholder="Pincode *" class="form-input">
                            <select name="new_address[type]" class="form-input">
                                <option value="home">Home</option>
                                <option value="work">Work</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <label class="flex items-center gap-2 mt-3 cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" class="rounded" checked>
                            <span class="text-gray-400 text-sm">Save this address</span>
                        </label>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="glass rounded-xl p-6" style="border: 1px solid rgba(255,255,255,0.06);">
                    <h2 class="text-white font-bold mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-cyan-500 text-black rounded-full flex items-center justify-center text-sm font-bold">2</span>
                        Payment Method
                    </h2>

                    <div class="space-y-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="razorpay" checked class="sr-only">
                            <div class="p-4 rounded-xl border-2 border-cyan-500 bg-cyan-500/10 transition-all payment-option" id="razorpay-option">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Online Payment</p>
                                        <p class="text-gray-400 text-xs">UPI, Cards, Net Banking, Wallets via Razorpay</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" class="sr-only">
                            <div class="p-4 rounded-xl border-2 border-white/10 transition-all payment-option hover:border-white/30" id="cod-option">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-green-600/20 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Cash on Delivery</p>
                                        <p class="text-gray-400 text-xs">Pay when your order arrives</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-2">
                <div class="glass rounded-xl p-6 sticky top-24" style="border: 1px solid rgba(255,255,255,0.06);">
                    <h2 class="text-white font-bold mb-4">Order Summary</h2>

                    @if(!empty($isBuyNow))
                    <p class="text-amber-300 text-xs font-semibold mb-3">Express checkout — cart unchanged</p>
                    @endif

                    <!-- Items -->
                    <div class="space-y-3 mb-5 max-h-48 overflow-y-auto">
                        @foreach($lines ?? [] as $line)
                        @if($line->product)
                        <div class="flex gap-3">
                            <img src="{{ $line->product->display_image }}" alt="{{ $line->product->name }}" class="w-14 h-16 rounded-lg object-cover bg-gray-800" loading="lazy">
                            <div class="flex-1 min-w-0">
                                <p class="text-white text-xs font-medium truncate">{{ $line->product->name }}</p>
                                <p class="text-gray-400 text-xs">
                                    Qty: {{ $line->quantity }}
                                    @if($line->size) · {{ $line->size }} @endif
                                    @if($line->color) · {{ $line->color }} @endif
                                </p>
                                @if($line->product->stall)
                                <p class="text-gray-500 text-[10px]">{{ $line->product->stall->name }}</p>
                                @endif
                            </div>
                            <p class="text-cyan-400 text-sm font-bold shrink-0">₹{{ number_format($line->line_total) }}</p>
                        </div>
                        @endif
                        @endforeach
                    </div>

                    <div class="gradient-line mb-4"></div>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Subtotal</span>
                            <span class="text-white">₹{{ number_format($subtotal) }}</span>
                        </div>
                        @if($discount > 0)
                        <div class="flex justify-between text-green-400">
                            <span>Discount</span>
                            <span>-₹{{ number_format($discount) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-400">Shipping</span>
                            <span class="{{ $shipping === 0 ? 'text-green-400' : 'text-white' }}">{{ $shipping === 0 ? 'FREE' : '₹' . $shipping }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">GST</span>
                            <span class="text-white">₹{{ number_format($tax) }}</span>
                        </div>
                        <div class="gradient-line my-2"></div>
                        <div class="flex justify-between text-lg font-bold">
                            <span class="text-white">Total</span>
                            <span class="text-cyan-400">₹{{ number_format($total) }}</span>
                        </div>
                    </div>

                    @if($errors->any())
                    <div class="mb-4 p-4 rounded-xl border border-red-500/30 bg-red-500/10 text-red-400 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <button type="submit" id="submit-btn" class="btn-gold w-full mt-6 py-3 text-base flex justify-center items-center gap-2 transition-all">
                        <span id="btn-text">Place Order →</span>
                        <svg id="btn-spinner" class="hidden animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </button>

                    <p class="text-gray-500 text-xs text-center mt-3">By placing order you agree to our Terms & Privacy Policy</p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const addressChecked = document.querySelector('input[name="address_id"]:checked');
    const newAddressForm = document.getElementById('new-address-form');
    
    if (!addressChecked && newAddressForm.classList.contains('hidden')) {
        e.preventDefault();
        alert('Please select a delivery address or add a new one.');
        return;
    }

    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-not-allowed');
    document.getElementById('btn-text').textContent = 'Processing...';
    document.getElementById('btn-spinner').classList.remove('hidden');
});
function toggleNewAddress() {
    const form = document.getElementById('new-address-form');
    form.classList.toggle('hidden');
    // Uncheck all saved address radio buttons
    document.querySelectorAll('input[name="address_id"]').forEach(r => r.checked = false);
}

// Payment method visual toggle
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.classList.remove('border-cyan-500', 'bg-cyan-500/10');
            opt.classList.add('border-white/10');
        });
        const option = document.getElementById(this.value + '-option');
        if (option) {
            option.classList.add('border-cyan-500', 'bg-cyan-500/10');
            option.classList.remove('border-white/10');
        }
    });
});

// Address card visual toggle
document.querySelectorAll('input[name="address_id"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.address-card').forEach(c => {
            c.classList.remove('border-cyan-500', 'bg-cyan-500/10');
            c.classList.add('border-white/10');
        });
        this.closest('label').querySelector('.address-card').classList.add('border-cyan-500', 'bg-cyan-500/10');
        this.closest('label').querySelector('.address-card').classList.remove('border-white/10');
    });
});
</script>
@endsection
