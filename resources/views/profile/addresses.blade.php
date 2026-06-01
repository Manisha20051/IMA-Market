@extends('layouts.app')

@section('title', 'My Addresses')

@section('content')
<div class="min-h-screen py-8 px-4">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('profile.index') }}" class="text-gray-400 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-white">Saved Addresses</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Address List -->
            <div class="lg:col-span-2 space-y-4">
                @forelse ($addresses as $address)
                <div class="glass rounded-2xl p-5 relative" style="border: 1px solid rgba(255,255,255,0.08);">
                    @if ($address->is_default)
                    <span class="absolute top-4 right-4 text-xs font-semibold px-2 py-1 rounded-full" style="background: rgba(0,212,255,0.15); color: #00d4ff; border: 1px solid rgba(0,212,255,0.3);">Default</span>
                    @endif

                    <div class="flex items-start gap-3 mb-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background: rgba(0,212,255,0.1);">
                            @if ($address->type === 'home')
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            @elseif ($address->type === 'work')
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            @else
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            @endif
                        </div>
                        <div>
                            <div class="font-semibold text-white">{{ $address->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ $address->type }}</div>
                        </div>
                    </div>

                    <p class="text-sm text-gray-300 leading-relaxed">
                        {{ $address->address_line1 }}@if($address->address_line2), {{ $address->address_line2 }}@endif<br>
                        {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}<br>
                        <span class="text-gray-400">Phone: {{ $address->phone }}</span>
                    </p>

                    <div class="flex items-center gap-3 mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.06);">
                        <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Remove this address?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition-colors">Remove</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="glass rounded-2xl p-12 text-center" style="border: 1px solid rgba(255,255,255,0.08);">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(255,255,255,0.05);">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-gray-400 font-medium">No saved addresses</p>
                    <p class="text-gray-600 text-sm mt-1">Add an address for faster checkout</p>
                </div>
                @endforelse
            </div>

            <!-- Add Address Form -->
            <div class="glass rounded-2xl p-6" style="border: 1px solid rgba(255,255,255,0.08); height: fit-content;">
                <h2 class="text-base font-semibold text-white mb-5">Add New Address</h2>

                @if (session('success'))
                <div class="mb-4 text-sm text-green-400 p-3 rounded-lg" style="background: rgba(34,197,94,0.1);">
                    {{ session('success') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="mb-4 text-sm text-red-400 p-3 rounded-lg" style="background: rgba(239,68,68,0.1);">
                    @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                    @endforeach
                </div>
                @endif

                <form action="{{ route('profile.addresses.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="Rahul Sharma" required>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Phone *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="9876543210" required>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Address Type *</label>
                        <select name="type" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" required>
                            <option value="home" {{ old('type') === 'home' ? 'selected' : '' }}>Home</option>
                            <option value="work" {{ old('type') === 'work' ? 'selected' : '' }}>Work</option>
                            <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Address Line 1 *</label>
                        <input type="text" name="address_line1" value="{{ old('address_line1') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="House/Flat no, Street" required>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Address Line 2</label>
                        <input type="text" name="address_line2" value="{{ old('address_line2') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="Landmark, Area">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">City *</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="Mumbai" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Pincode *</label>
                            <input type="text" name="pincode" value="{{ old('pincode') }}" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);" placeholder="400001" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1">State *</label>
                        <select name="state" class="w-full px-3 py-2.5 rounded-xl text-sm text-white border outline-none focus:border-cyan-400 transition-colors" style="background: rgba(15,15,25,1); border-color: rgba(255,255,255,0.1);" required>
                            <option value="">Select State</option>
                            @foreach (['Andhra Pradesh','Assam','Bihar','Chhattisgarh','Delhi','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'] as $state)
                            <option value="{{ $state }}" {{ old('state') === $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} class="accent-cyan-400 w-4 h-4">
                        <span class="text-sm text-gray-300">Set as default address</span>
                    </label>

                    <button type="submit" class="w-full py-3 rounded-xl font-semibold text-black text-sm transition-all hover:opacity-90" style="background: linear-gradient(135deg, #00d4ff, #0066ff);">
                        Save Address
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
