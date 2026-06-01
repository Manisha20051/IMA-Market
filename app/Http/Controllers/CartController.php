<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Services\GstService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private GstService $gstService
    ) {}

    public function index()
    {
        $cartItems = $this->getCartQuery()->where('saved_for_later', false)
            ->with('product.brand', 'product.stall')->get();

        $savedItems = $this->getCartQuery()->where('saved_for_later', true)
            ->with('product.brand')->get();

        $lines = $cartItems->map(fn ($item) => (object) [
            'product'    => $item->product,
            'quantity'   => $item->quantity,
            'line_total' => ($item->product->sale_price ?? $item->product->price) * $item->quantity,
        ]);

        $gstCalc = $this->gstService->calculateForLines($lines);
        $subtotal = $gstCalc['subtotal'];
        $couponCode = session('coupon_code');
        $discount = session('discount', 0);
        $shipping = $subtotal > 499 ? 0 : 49;
        $tax = $gstCalc['gst_total'];
        $total = $subtotal - $discount + $shipping + $tax;

        return view('cart.index', compact('cartItems', 'savedItems', 'subtotal', 'discount', 'shipping', 'tax', 'total', 'couponCode'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $product = Product::marketplaceVisible()->findOrFail($request->product_id);

        if ($product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock.');
        }

        $existing = $this->getCartQuery()
            ->where('product_id', $request->product_id)
            ->where('size', $request->size)
            ->where('color', $request->color)
            ->where('saved_for_later', false)
            ->first();

        if ($existing) {
            $newQuantity = $existing->quantity + (int) $request->quantity;
            if ($product->stock_quantity < $newQuantity) {
                return back()->with('error', 'Only ' . $product->stock_quantity . ' units are available.');
            }
            $existing->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'size' => $request->size,
                'color' => $request->color,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'cart_count' => $this->getCartCount()]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, Cart $cart)
    {
        $this->authorizeCart($cart);
        $request->validate(['quantity' => 'required|integer|min:1|max:10']);

        if ($cart->product && $cart->product->stock_quantity < $request->quantity) {
            return back()->with('error', 'Only ' . $cart->product->stock_quantity . ' units are available.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Cart $cart)
    {
        $this->authorizeCart($cart);
        $cart->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    public function saveForLater(Cart $cart)
    {
        $this->authorizeCart($cart);
        $cart->update(['saved_for_later' => true]);
        return back()->with('success', 'Item saved for later.');
    }

    public function moveToCart(Cart $cart)
    {
        $this->authorizeCart($cart);
        $cart->update(['saved_for_later' => false]);
        return back()->with('success', 'Item moved to cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);

        $stallIds = $this->getCartQuery()
            ->where('saved_for_later', false)
            ->whereHas('product', fn ($query) => $query->marketplaceVisible())
            ->with('product:id,stall_id')
            ->get()
            ->pluck('product.stall_id')
            ->filter()
            ->unique();

        $coupon = Coupon::where('code', strtoupper($request->coupon_code))
            ->where(function ($query) use ($stallIds) {
                $query->whereNull('stall_id')->orWhereIn('stall_id', $stallIds);
            })
            ->first();

        if (!$coupon || !$coupon->isValid()) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        $cartItems = $this->getCartQuery()->where('saved_for_later', false)
            ->whereHas('product', fn ($query) => $query->marketplaceVisible())
            ->with('product')->get();
        $eligibleItems = $coupon->stall_id
            ? $cartItems->filter(fn ($item) => $item->product->stall_id === $coupon->stall_id)
            : $cartItems;
        $subtotal = $eligibleItems->sum(fn($item) => ($item->product->sale_price ?? $item->product->price) * $item->quantity);

        $discount = $coupon->calculateDiscount($subtotal);

        if ($discount <= 0) {
            return back()->with('error', "Minimum order amount is ₹{$coupon->min_order_amount} for this coupon.");
        }

        session(['coupon_code' => $coupon->code, 'coupon_id' => $coupon->id, 'discount' => $discount]);

        return back()->with('success', "Coupon applied! You save ₹{$discount}");
    }

    public function removeCoupon()
    {
        session()->forget(['coupon_code', 'coupon_id', 'discount']);
        return back()->with('success', 'Coupon removed.');
    }

    private function getCartQuery()
    {
        $query = Cart::query();
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }
        return $query->whereHas('product', fn ($product) => $product->marketplaceVisible());
    }

    private function getCartCount(): int
    {
        return $this->getCartQuery()->where('saved_for_later', false)->sum('quantity');
    }

    private function authorizeCart(Cart $cart): void
    {
        $owned = auth()->check()
            ? $cart->user_id === auth()->id()
            : $cart->user_id === null && $cart->session_id === session()->getId();

        abort_unless($owned, 403);
    }
}
