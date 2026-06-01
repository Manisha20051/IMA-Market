<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::where('user_id', auth()->id())
            ->whereHas('product', fn ($query) => $query->marketplaceVisible())
            ->with('product.brand', 'product.category')
            ->latest()
            ->get();

        return view('wishlist.index', compact('items'));
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        Product::marketplaceVisible()->findOrFail($request->product_id);

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
            ]);
            $wishlisted = true;
        }

        $count = Wishlist::where('user_id', auth()->id())->count();

        if ($request->expectsJson()) {
            return response()->json(['wishlisted' => $wishlisted, 'count' => $count]);
        }

        return back()->with('success', $wishlisted ? 'Added to wishlist!' : 'Removed from wishlist.');
    }

    public function remove(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== auth()->id()) {
            abort(403);
        }
        $wishlist->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
}
