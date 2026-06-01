<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::whereNull('stall_id')->latest()->paginate(20);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => new Coupon]);
    }

    public function store(Request $request)
    {
        Coupon::create($this->validated($request) + ['stall_id' => null]);

        return redirect()->route('super-admin.coupons.index')
            ->with('success', 'Platform coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        $this->assertPlatformCoupon($coupon);

        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $this->assertPlatformCoupon($coupon);
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('super-admin.coupons.index')
            ->with('success', 'Platform coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $this->assertPlatformCoupon($coupon);
        $coupon->update(['is_active' => false]);

        return back()->with('success', 'Platform coupon deactivated.');
    }

    private function assertPlatformCoupon(Coupon $coupon): void
    {
        abort_unless($coupon->stall_id === null, 404);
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
