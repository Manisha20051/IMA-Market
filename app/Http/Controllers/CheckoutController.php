<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Mail\OrderConfirmation;
use App\Services\CommissionService;
use App\Services\GstService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function __construct(
        private GstService $gstService,
        private CommissionService $commissionService
    ) {}

    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:10',
            'size'       => 'nullable|string',
            'color'      => 'nullable|string',
        ]);

        if (! auth()->check()) {
            return redirect()->route('login')->with('info', 'Please login to continue with Buy Now.');
        }

        $product = Product::marketplaceVisible()->findOrFail($request->product_id);

        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock for Buy Now.');
        }

        session([
            'buy_now' => [
                'product_id' => $product->id,
                'quantity'   => (int) $request->quantity,
                'size'       => $request->size,
                'color'      => $request->color,
            ],
            'checkout_mode' => 'buy_now',
        ]);

        return redirect()->route('checkout.index');
    }

    public function index()
    {
        $lines = $this->getCheckoutLines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Nothing to checkout.');
        }

        $addresses = auth()->user()->addresses()->get();
        $totals = $this->calculateTotals($lines);
        $isBuyNow = session('checkout_mode') === 'buy_now';

        return view('checkout.index', array_merge($totals, [
            'addresses'  => $addresses,
            'lines'      => $lines,
            'isBuyNow'   => $isBuyNow,
            'cartItems'  => $isBuyNow ? collect() : $this->getCartItems(),
        ]));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required_without:new_address|nullable|exists:addresses,id',
            'new_address.name' => 'required_without:address_id|nullable|string',
            'new_address.phone' => 'required_without:address_id|nullable|string',
            'new_address.address_line1' => 'required_without:address_id|nullable|string',
            'new_address.city' => 'required_without:address_id|nullable|string',
            'new_address.state' => 'required_without:address_id|nullable|string',
            'new_address.pincode' => 'required_without:address_id|nullable|string',
            'payment_method' => 'required|in:razorpay,cod',
        ]);

        $lines = $this->getCheckoutLines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        if ($request->address_id) {
            $shippingAddress = Address::where('id', $request->address_id)
                ->where('user_id', auth()->id())
                ->firstOrFail()
                ->toArray();
        } else {
            $shippingAddress = $request->new_address;
            if ($request->save_address) {
                Address::create(['user_id' => auth()->id(), ...$request->new_address]);
            }
        }

        $totals = $this->calculateTotals($lines);
        $couponId = session('coupon_id');
        $isBuyNow = session('checkout_mode') === 'buy_now';

        DB::beginTransaction();
        try {
            $order = Order::create([
                'order_number'       => 'IMA' . strtoupper(Str::random(8)),
                'user_id'            => auth()->id(),
                'coupon_id'          => $couponId,
                'subtotal'           => $totals['subtotal'],
                'discount_amount'    => $totals['discount'],
                'shipping_amount'    => $totals['shipping'],
                'tax_amount'         => $totals['tax'],
                'total_amount'       => $totals['total'],
                'status'             => 'pending',
                'payment_status'     => 'pending',
                'payment_method'     => $request->payment_method,
                'shipping_address'   => $shippingAddress,
                'estimated_delivery' => Carbon::now()->addDays(rand(3, 7)),
                'tracking_id'        => 'IMA' . strtoupper(Str::random(10)),
            ]);

            foreach ($lines as $line) {
                $product = $line->product;
                $rate = $this->gstService->defaultRateForProduct($product);
                $gstAmount = round($line->line_total * ($rate / 100), 2);

                OrderItem::create([
                    'order_id'       => $order->id,
                    'product_id'     => $product->id,
                    'stall_id'       => $product->stall_id,
                    'seller_status'  => 'pending',
                    'product_name'   => $product->name,
                    'product_image'  => $product->thumbnail,
                    'brand_name'     => $product->brand?->name,
                    'price'          => $product->price,
                    'sale_price'     => $product->sale_price,
                    'quantity'       => $line->quantity,
                    'size'           => $line->size,
                    'color'          => $line->color,
                    'total'          => $line->line_total,
                    'gst_percentage' => $rate,
                    'gst_amount'     => $gstAmount,
                ]);
            }

            $this->commissionService->applyToOrder($order->fresh());

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Failed to create order. Please try again.');
        }

        if ($request->payment_method === 'razorpay') {
            try {
                $razorpayOrderId = $this->createRazorpayOrder($order);
                $order->update(['razorpay_order_id' => $razorpayOrderId]);
            } catch (\Exception $e) {
                //
            }

            return redirect()->route('checkout.razorpay', $order);
        }

        try {
            $this->completeOrderFulfillment($order, $isBuyNow);
            $order->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        } catch (\Exception $e) {
            //
        }

        try {
            Mail::to(auth()->user()->email)->send(new OrderConfirmation($order));
        } catch (\Exception $e) {
            //
        }

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Order placed successfully! Your order number is ' . $order->order_number);
    }

    public function razorpay(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $razorpayKey = config('services.razorpay.key_id');

        if (! $razorpayKey) {
            return redirect()->route('checkout.failure', $order->order_number)
                ->with('error', 'Payment gateway is not configured. Please contact support.');
        }

        if (! $order->razorpay_order_id) {
            try {
                $rzpOrderId = $this->createRazorpayOrder($order);
                $order->update(['razorpay_order_id' => $rzpOrderId]);
                $order->refresh();
            } catch (\Exception $e) {
                return redirect()->route('checkout.failure', $order->order_number)
                    ->with('error', 'Could not initiate payment: ' . $e->getMessage());
            }
        }

        $amountInPaise = (int) round((float) $order->total_amount * 100);

        return view('checkout.razorpay', compact('order', 'razorpayKey', 'amountInPaise'));
    }

    public function verifyPayment(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Payment already confirmed.');
        }

        $secret = config('services.razorpay.key_secret');

        if (! $secret) {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('checkout.failure', $order->order_number)
                ->with('error', 'Payment gateway secret is not configured.');
        }

        $expectedSignature = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            $secret
        );

        if (! hash_equals($expectedSignature, $request->razorpay_signature)) {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('checkout.failure', $order->order_number)
                ->with('error', 'Payment verification failed. Signature mismatch.');
        }

        $isBuyNow = session('checkout_mode') === 'buy_now';

        DB::transaction(function () use ($order, $request, $isBuyNow) {
            $order->refresh()->load('items.product');

            if ($order->payment_status !== 'paid') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock_quantity', $item->quantity);
                        $item->product->increment('sold_count', $item->quantity);
                    }
                }

                if (! $isBuyNow) {
                    Cart::where('user_id', $order->user_id)
                        ->where('saved_for_later', false)
                        ->delete();
                }

                if ($order->coupon_id) {
                    Coupon::find($order->coupon_id)?->increment('used_count');
                }
            }

            $order->update([
                'status'              => 'confirmed',
                'payment_status'      => 'paid',
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id'   => $request->razorpay_order_id,
                'confirmed_at'        => now(),
            ]);
        });

        session()->forget(['coupon_code', 'coupon_id', 'discount', 'buy_now', 'checkout_mode']);

        try {
            Mail::to(auth()->user()->email)->send(new OrderConfirmation($order));
        } catch (\Exception $e) {
            //
        }

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Payment successful! Your order has been confirmed.');
    }

    public function success(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items', 'items.product'])
            ->firstOrFail();

        session()->forget(['buy_now', 'checkout_mode']);

        return view('checkout.success', compact('order'));
    }

    public function failure(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('checkout.failure', compact('order'));
    }

    private function getCheckoutLines(): Collection
    {
        if (session('checkout_mode') === 'buy_now' && session('buy_now')) {
            $data = session('buy_now');
            $product = Product::marketplaceVisible()->find($data['product_id']);
            if (! $product) {
                return collect();
            }
            $qty = (int) ($data['quantity'] ?? 1);
            $unit = (float) ($product->sale_price ?? $product->price);

            return collect([(object) [
                'product'    => $product,
                'quantity'   => $qty,
                'size'       => $data['size'] ?? null,
                'color'      => $data['color'] ?? null,
                'line_total' => $unit * $qty,
            ]]);
        }

        return $this->getCartItems()->map(function ($item) {
            $unit = (float) ($item->product->sale_price ?? $item->product->price);

            return (object) [
                'product'    => $item->product,
                'quantity'   => $item->quantity,
                'size'       => $item->size,
                'color'      => $item->color,
                'line_total' => $unit * $item->quantity,
            ];
        });
    }

    private function getCartItems(): Collection
    {
        return Cart::where('user_id', auth()->id())
            ->where('saved_for_later', false)
            ->whereHas('product', fn ($query) => $query->marketplaceVisible())
            ->with('product.brand', 'product.stall')
            ->get();
    }

    private function calculateTotals(Collection $lines): array
    {
        $gstCalc = $this->gstService->calculateForLines($lines);
        $subtotal = $gstCalc['subtotal'];
        $discount = session('discount', 0);
        $shipping = $subtotal > 499 ? 0 : 49;
        $tax = $gstCalc['gst_total'];
        $total = $subtotal - $discount + $shipping + $tax;

        return compact('subtotal', 'discount', 'shipping', 'tax', 'total') + ['gst_breakdown' => $gstCalc['breakdown']];
    }

    private function createRazorpayOrder(Order $order): string
    {
        $key = config('services.razorpay.key_id');
        $secret = config('services.razorpay.key_secret');

        if (! $key || ! $secret) {
            throw new \RuntimeException(
                'Razorpay keys are missing. Add RAZORPAY_KEY and RAZORPAY_SECRET to your .env file.'
            );
        }

        $amountInPaise = (int) round((float) $order->total_amount * 100);

        if ($amountInPaise < 100) {
            throw new \RuntimeException('Order amount is too low for Razorpay (minimum ₹1).');
        }

        $response = Http::withBasicAuth($key, $secret)
            ->timeout(30)
            ->retry(2, 500)
            ->acceptJson()
            ->post('https://api.razorpay.com/v1/orders', [
                'amount'          => $amountInPaise,
                'currency'        => 'INR',
                'receipt'         => substr($order->order_number, 0, 40),
                'payment_capture' => 1,
                'notes'           => [
                    'order_number' => $order->order_number,
                    'user_id'      => (string) $order->user_id,
                ],
            ]);

        if ($response->failed()) {
            $errorDesc = $response->json('error.description')
                ?? $response->json('error.code')
                ?? 'Unable to create Razorpay order. HTTP ' . $response->status();
            throw new \RuntimeException($errorDesc);
        }

        $rzpOrderId = $response->json('id');

        if (! $rzpOrderId) {
            throw new \RuntimeException('Razorpay returned an empty order ID.');
        }

        return $rzpOrderId;
    }

    private function completeOrderFulfillment(Order $order, bool $isBuyNow): void
    {
        $order->load('items.product');

        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->decrement('stock_quantity', $item->quantity);
                $item->product->increment('sold_count', $item->quantity);
            }
        }

        if ($order->coupon_id) {
            Coupon::find($order->coupon_id)?->increment('used_count');
        }

        if (! $isBuyNow) {
            Cart::where('user_id', $order->user_id)
                ->where('saved_for_later', false)
                ->delete();
        }

        session()->forget(['coupon_code', 'coupon_id', 'discount', 'buy_now', 'checkout_mode']);
    }
}
