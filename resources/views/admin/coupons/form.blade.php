@extends('admin.layout')
@section('title', $coupon->exists ? 'Edit Coupon' : 'Add Coupon')

@section('content')
<h1 class="text-2xl font-bold text-white mb-6">{{ $coupon->exists ? 'Edit' : 'Add' }} Platform Coupon</h1>
<form method="POST" action="{{ $coupon->exists ? route('super-admin.coupons.update', $coupon) : route('super-admin.coupons.store') }}" class="glass-card p-6 max-w-xl space-y-4">
    @csrf
    @if($coupon->exists) @method('PUT') @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="text-gray-400 text-sm">Code</label><input name="code" value="{{ old('code', $coupon->code) }}" required class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white uppercase"></div>
        <div><label class="text-gray-400 text-sm">Type</label><select name="type" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"><option value="percent" @selected(old('type', $coupon->type) === 'percent')>Percent</option><option value="flat" @selected(old('type', $coupon->type) === 'flat')>Flat Rs.</option></select></div>
        <div><label class="text-gray-400 text-sm">Value</label><input name="value" type="number" step="0.01" min="0" value="{{ old('value', $coupon->value) }}" required class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
        <div><label class="text-gray-400 text-sm">Min Order Rs.</label><input name="min_order_amount" type="number" min="0" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
        <div><label class="text-gray-400 text-sm">Usage Limit</label><input name="usage_limit" type="number" min="1" value="{{ old('usage_limit', $coupon->usage_limit) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
        <div><label class="text-gray-400 text-sm">Per User Limit</label><input name="per_user_limit" type="number" min="1" value="{{ old('per_user_limit', $coupon->per_user_limit ?? 1) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
        <div><label class="text-gray-400 text-sm">Valid From</label><input name="valid_from" type="date" value="{{ old('valid_from', $coupon->valid_from?->format('Y-m-d')) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
        <div><label class="text-gray-400 text-sm">Valid Till</label><input name="valid_till" type="date" value="{{ old('valid_till', $coupon->valid_till?->format('Y-m-d')) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
    </div>
    <div><label class="text-gray-400 text-sm">Description</label><input name="description" value="{{ old('description', $coupon->description) }}" class="w-full mt-1 bg-gray-900 border border-white/10 rounded-lg px-3 py-2 text-white"></div>
    <label class="flex items-center gap-2 text-sm text-gray-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))> Active</label>
    <button type="submit" class="btn-admin">Save Coupon</button>
</form>
@endsection
