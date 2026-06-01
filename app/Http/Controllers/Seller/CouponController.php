<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::where('stall_id', auth('seller')->user()->stall_id)->latest()->paginate(20);

        return view('seller.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('seller.coupons.form', ['coupon' => new Coupon]);
    }

    public function store(Request $request)
    {
        Coupon::create($this->validated($request) + ['stall_id' => auth('seller')->user()->stall_id]);

        return redirect()->route('seller.coupons.index')->with('success', 'Coupon created for your stall.');
    }

    public function edit(Coupon $coupon)
    {
        $this->assertOwned($coupon);

        return view('seller.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $this->assertOwned($coupon);
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('seller.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $this->assertOwned($coupon);
        $coupon->update(['is_active' => false]);

        return back()->with('success', 'Coupon deactivated.');
    }

    private function assertOwned(Coupon $coupon): void
    {
        abort_unless($coupon->stall_id === auth('seller')->user()->stall_id, 403);
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        return $request->validate([
            'code'             => 'required|string|max:50|unique:coupons,code,' . ($coupon?->id ?? 'NULL'),
            'description'      => 'nullable|string|max:255',
            'type'             => 'required|in:percent,flat',
            'value'            => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount'     => 'nullable|numeric|min:0',
            'usage_limit'      => 'nullable|integer|min:1',
            'per_user_limit'   => 'nullable|integer|min:1',
            'valid_from'       => 'nullable|date',
            'valid_till'       => 'nullable|date|after_or_equal:valid_from',
            'is_active'        => 'boolean',
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }
}
