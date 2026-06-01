@extends('layouts.app')
@section('title', 'Complete Payment - IMA MARKET')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12"
     style="background: radial-gradient(ellipse at top, #0d1529 0%, #060a12 60%);">

    <div class="w-full max-w-md">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-4"
                 style="background: linear-gradient(135deg,#00d4ff,#0066ff);">
                <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">Secure Payment</h1>
            <p class="text-gray-400 text-sm mt-1">Complete your order safely</p>
        </div>

        {{-- Order Summary Card --}}
        <div class="rounded-2xl p-6 mb-4"
             style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">

            <div class="flex items-center justify-between mb-4">
                <span class="text-gray-400 text-sm">Order Number</span>
                <span class="text-cyan-400 font-mono font-semibold text-sm">{{ $order->order_number }}</span>
            </div>

            {{-- Items preview --}}
            @if($order->items && $order->items->count())
            <div class="space-y-2 mb-4 max-h-36 overflow-y-auto pr-1">
                @foreach($order->items->take(3) as $item)
                <div class="flex items-center gap-3">
                    @if($item->product_image)
                    <img src="{{ $item->product_image }}"
                         alt="{{ $item->product_name }}"
                         class="w-10 h-12 rounded-lg object-cover flex-shrink-0"
                         style="background:#111c2e;"
                         onerror="this.style.display='none'">
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-xs font-medium truncate">{{ $item->product_name }}</p>
                        <p class="text-gray-500 text-xs">Qty: {{ $item->quantity }}</p>
                    </div>
                    <span class="text-gray-300 text-xs font-semibold flex-shrink-0">₹{{ number_format($item->total) }}</span>
                </div>
                @endforeach
                @if($order->items->count() > 3)
                <p class="text-gray-500 text-xs text-center pt-1">+{{ $order->items->count() - 3 }} more items</p>
                @endif
            </div>
            @endif

            <div class="border-t border-white/5 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-400">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($order->subtotal) }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="flex justify-between text-green-400">
                    <span>Discount</span>
                    <span>-₹{{ number_format($order->discount_amount) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-gray-400">
                    <span>Shipping</span>
                    <span class="{{ $order->shipping_amount == 0 ? 'text-green-400' : 'text-gray-300' }}">
                        {{ $order->shipping_amount == 0 ? 'FREE' : '₹'.number_format($order->shipping_amount) }}
                    </span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>GST (18%)</span>
                    <span>₹{{ number_format($order->tax_amount) }}</span>
                </div>
                <div class="flex justify-between text-white font-bold text-base pt-2 border-t border-white/5 mt-1">
                    <span>Total</span>
                    <span style="color:#00d4ff;">₹{{ number_format($order->total_amount) }}</span>
                </div>
            </div>
        </div>

        {{-- Pay Button --}}
        <button id="pay-btn"
                class="w-full py-4 rounded-xl font-bold text-base text-black transition-all hover:opacity-90 active:scale-[0.99]"
                style="background: linear-gradient(135deg,#fbbf24,#f59e0b);">
            <span id="pay-btn-text" style="display:flex; align-items:center; justify-content:center; gap:8px;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Pay ₹{{ number_format($order->total_amount) }} Now
            </span>
            <span id="pay-btn-loading" style="display:none; align-items:center; justify-content:center; gap:8px;">
                <svg style="width:20px;height:20px;animation:spin 1s linear infinite;" fill="none" viewBox="0 0 24 24">
                    <circle style="opacity:0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path style="opacity:0.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Processing...
            </span>
        </button>

        {{-- Error message area --}}
        <div id="payment-error"
             style="display:none; margin-top:16px; padding:16px; border-radius:12px; font-size:14px; color:#fca5a5; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3);">
            <div style="display:flex; align-items:flex-start; gap:8px;">
                <svg style="width:16px;height:16px;margin-top:2px;flex-shrink:0;color:#f87171;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span id="payment-error-text"></span>
            </div>
        </div>

        {{-- Trust badges --}}
        <div style="margin-top:24px; display:flex; align-items:center; justify-content:center; gap:16px; color:#4b5563; font-size:12px;">
            <div style="display:flex; align-items:center; gap:6px;">
                <svg style="width:14px;height:14px;color:#22c55e;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
                256-bit SSL
            </div>
            <div style="width:1px;height:12px;background:rgba(255,255,255,0.1);"></div>
            <div style="display:flex; align-items:center; gap:6px;">
                <svg style="width:14px;height:14px;color:#60a5fa;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Secured by Razorpay
            </div>
            <div style="width:1px;height:12px;background:rgba(255,255,255,0.1);"></div>
            <span>UPI · Cards · Wallets</span>
        </div>

        {{-- Back link --}}
        <div style="text-align:center; margin-top:16px;">
            <a href="{{ route('checkout.index') }}"
               style="color:#6b7280; font-size:12px; text-decoration:none;"
               onmouseover="this.style.color='#d1d5db'"
               onmouseout="this.style.color='#6b7280'">
                ← Back to checkout
            </a>
        </div>
    </div>
</div>

{{-- Hidden POST form — submitted after Razorpay callback --}}
<form id="rzp-callback-form"
      method="POST"
      action="{{ route('checkout.verify', $order->id) }}"
      style="display:none;">
    @csrf
    <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
    <input type="hidden" name="razorpay_order_id"   id="rzp_order_id">
    <input type="hidden" name="razorpay_signature"  id="rzp_signature">
</form>

<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

{{-- Load Razorpay Checkout.js BEFORE our script --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    'use strict';

    /* ------------------------------------------------------------------ */
    /* All dynamic values injected via @json() — safe, no string concat    */
    /* ------------------------------------------------------------------ */
    <script>
(function () {
    'use strict';

    // Dynamic values

    var RZP_KEY      = @json($razorpayKey);
    var RZP_ORDER_ID = @json($order->razorpay_order_id);
    var AMOUNT_PAISE = @json($amountInPaise);
    var ORDER_NUMBER = @json($order->order_number);
    var USER_NAME    = @json(auth()->user()->name);
    var USER_EMAIL   = @json(auth()->user()->email);
    var USER_PHONE   = @json(auth()->user()->phone ?? '');


    /* ------------------------------------------------------------------ */
    /* DOM refs                                                             */
    /* ------------------------------------------------------------------ */
    var payBtn        = document.getElementById('pay-btn');
    var payBtnText    = document.getElementById('pay-btn-text');
    var payBtnLoading = document.getElementById('pay-btn-loading');
    var errorBox      = document.getElementById('payment-error');
    var errorText     = document.getElementById('payment-error-text');

    /* ------------------------------------------------------------------ */
    /* Helpers                                                              */
    /* ------------------------------------------------------------------ */
    function showError(msg) {
        errorText.textContent = msg || 'An unexpected error occurred. Please try again.';
        errorBox.style.display = 'block';
        payBtn.disabled = false;
        payBtnText.style.display = 'flex';
        payBtnLoading.style.display = 'none';
    }

    function setLoading(on) {
        payBtn.disabled = on;
        payBtnText.style.display  = on ? 'none' : 'flex';
        payBtnLoading.style.display = on ? 'flex' : 'none';
    }

    /* ------------------------------------------------------------------ */
    /* Pre-flight guards                                                    */
    /* ------------------------------------------------------------------ */
    if (typeof Razorpay === 'undefined') {
        showError('Payment gateway failed to load. Please check your internet connection and refresh the page.');
        return;
    }

    if (!RZP_KEY) {
        showError('Payment gateway is not configured. Please contact support.');
        return;
    }

    if (!RZP_ORDER_ID) {
        showError('Payment session is invalid (missing order ID). Please go back and try placing the order again.');
        return;
    }

    if (!AMOUNT_PAISE || AMOUNT_PAISE < 100) {
        showError('Order amount is invalid. Please contact support.');
        return;
    }

    /* ------------------------------------------------------------------ */
    /* Razorpay options                                                     */
    /* ------------------------------------------------------------------ */
    var options = {
        key:         RZP_KEY,
        amount:      AMOUNT_PAISE,   /* integer paise — MUST NOT be a float */
        currency:    'INR',
        name:        'IMA MARKET',
        description: 'Order #' + ORDER_NUMBER,
        order_id:    RZP_ORDER_ID,   /* rzp_live_xxx or rzp_test_xxx — REQUIRED */

        handler: function (response) {
            /* Payment succeeded on Razorpay side — verify server-side */
            setLoading(true);
            document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
            document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
            document.getElementById('rzp_signature').value  = response.razorpay_signature;
            document.getElementById('rzp-callback-form').submit();
        },

        prefill: {
            name:    USER_NAME,
            email:   USER_EMAIL,
            contact: USER_PHONE
        },

        notes: {
            order_number: ORDER_NUMBER
        },

        theme: {
            color: '#00d4ff'
        },

        modal: {
            backdropclose: false,
            escape:        true,
            animation:     true,
            ondismiss: function () {
                /* User closed the popup — reset button, keep page open */
                setLoading(false);
            }
        }
    };

    var rzp = new Razorpay(options);

    /* Handle payment failure events from Razorpay */
    rzp.on('payment.failed', function (response) {
        var msg = (response.error && (response.error.description || response.error.reason))
            || 'Payment failed. Please try a different payment method or contact your bank.';
        showError(msg);
    });

    /* ------------------------------------------------------------------ */
    /* Button click                                                         */
    /* ------------------------------------------------------------------ */
    payBtn.addEventListener('click', function () {
        errorBox.style.display = 'none';
        setLoading(true);
        rzp.open();
    });

}());
</script>
@endsection
