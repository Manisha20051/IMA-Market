@extends('seller.layout')
@section('title', 'Customize Storefront')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Customize Your Stall</h1>
    <p class="text-gray-500 text-sm mt-1">Banner, logo & description shown on your public storefront</p>
</div>

<form action="{{ route('seller.storefront.update') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-6">
    @csrf @method('PATCH')

    <div class="glass-card p-6 space-y-4">
        <div>
            <label class="text-gray-400 text-sm">Stall Name</label>
            <input type="text" name="name" value="{{ old('name', $stall->name) }}" class="form-input-seller mt-1" required>
        </div>
        <div>
            <label class="text-gray-400 text-sm">Description</label>
            <textarea name="description" rows="4" class="form-input-seller mt-1" required>{{ old('description', $stall->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-gray-400 text-sm">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $stall->phone) }}" class="form-input-seller mt-1">
            </div>
            <div>
                <label class="text-gray-400 text-sm">Address</label>
                <input type="text" name="address" value="{{ old('address', $stall->address) }}" class="form-input-seller mt-1">
            </div>
        </div>
    </div>

    <div class="glass-card p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="text-gray-400 text-sm block mb-2">Logo</label>
            @if($stall->logo_url)
            <img src="{{ $stall->logo_url }}" class="w-20 h-20 rounded-xl object-cover mb-2 border border-white/10">
            @endif
            <input type="file" name="logo" accept="image/*" class="form-input-seller text-sm file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-amber-500/20 file:text-amber-200">
        </div>
        <div>
            <label class="text-gray-400 text-sm block mb-2">Banner</label>
            @if($stall->banner_url)
            <img src="{{ $stall->banner_url }}" class="w-full h-20 rounded-xl object-cover mb-2 border border-white/10">
            @endif
            <input type="file" name="banner" accept="image/*" class="form-input-seller text-sm file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-amber-500/20 file:text-amber-200">
        </div>
    </div>

    <button type="submit" class="btn-seller py-3 px-8">Save Storefront</button>
    <a href="{{ route('stalls.show', $stall->slug) }}" target="_blank" class="text-cyan-400 text-sm ml-4 hover:underline">Preview public stall →</a>
</form>
@endsection
