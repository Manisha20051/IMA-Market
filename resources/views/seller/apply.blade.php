@extends('layouts.app')
@section('title', 'Open Your Stall - IMA MARKET')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="text-center mb-10">
        <p class="text-xs font-bold uppercase tracking-wide text-amber-300">Become a Seller</p>
        <h1 class="text-3xl sm:text-4xl font-black text-white mt-2">
            @if(!empty($isReapply))
                Resubmit Your Stall Application
            @else
                Open Your Stall on IMA MARKET
            @endif
        </h1>
        <p class="text-gray-400 mt-3 max-w-xl mx-auto">
            @if(!empty($isReapply))
                Update your documents and stall details. Your application will return to pending review.
            @else
                Join our digital mall. List products, manage orders, and grow your brand after admin verification.
            @endif
        </p>
    </div>

    @if(!empty($isPlatformAdmin))
    <div class="glass rounded-2xl p-6 mb-6 border border-cyan-500/30 bg-cyan-500/10 text-center">
        <p class="text-cyan-200 text-sm">You are logged in as <strong>Platform Admin</strong>. Seller registration is for independent merchants only.</p>
        <a href="{{ route('super-admin.dashboard') }}" class="text-cyan-400 text-sm mt-3 inline-block hover:underline">Go to Super Admin →</a>
    </div>
    @endif

    @if(!empty($loggedInApplicant) && empty($isReapply))
    <div class="glass rounded-2xl p-4 mb-6 border border-amber-500/20 text-sm text-amber-200">
        Logged in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}). Only stall and verification details are required.
    </div>
    @endif

    @if(!empty($isReapply) && !empty($existingStall?->rejection_reason))
    <div class="glass rounded-2xl p-4 mb-6 border border-red-500/25 bg-red-500/10 text-sm text-red-200">
        <strong>Previous rejection:</strong> {{ $existingStall->rejection_reason }}
    </div>
    @endif

    <form action="{{ route('seller.apply.store') }}" method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-6 sm:p-8 space-y-8 {{ !empty($isPlatformAdmin) ? 'opacity-50 pointer-events-none' : '' }}" style="border: 1px solid rgba(255,255,255,0.08);">
        @csrf

        @if(empty($loggedInApplicant) || !empty($isReapply))
        <div>
            <h2 class="text-white font-bold mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-cyan-500 text-black text-sm flex items-center justify-center font-black">1</span>
                {{ !empty($isReapply) ? 'Owner Details' : 'Account Details' }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="text-gray-400 text-sm mb-1 block">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-input" required>
                </div>
                @if(empty($isReapply))
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" required>
                </div>
                @endif
                <div class="{{ empty($isReapply) ? '' : 'md:col-span-2' }}">
                    <label class="text-gray-400 text-sm mb-1 block">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="form-input" required>
                </div>
                @if(empty($isReapply) && empty($loggedInApplicant))
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Password *</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Confirm Password *</label>
                    <input type="password" name="password_confirmation" class="form-input" required>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div>
            <h2 class="text-white font-bold mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-cyan-500 text-black text-sm flex items-center justify-center font-black">{{ (empty($loggedInApplicant) || !empty($isReapply)) ? '2' : '1' }}</span>
                Stall Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Stall Name *</label>
                    <input type="text" name="stall_name" value="{{ old('stall_name', $existingStall->name ?? '') }}" class="form-input" placeholder="e.g. Royal Ethnic Studio" required>
                </div>
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Stall Category *</label>
                    <select name="stall_category" class="form-input" required>
                        <option value="">Select category</option>
                        @foreach($stallCategories as $cat)
                        <option value="{{ $cat }}" @selected(old('stall_category', $existingStall->category ?? '') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="text-gray-400 text-sm mb-1 block">Business Address *</label>
                    <textarea name="address" rows="3" class="form-input" required>{{ old('address', $existingStall->address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-white font-bold mb-4 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-cyan-500 text-black text-sm flex items-center justify-center font-black">{{ (empty($loggedInApplicant) || !empty($isReapply)) ? '3' : '2' }}</span>
                Verification Documents
            </h2>
            <p class="text-gray-500 text-sm mb-4">
                @if(!empty($isReapply))
                    Upload new images only if you need to replace documents. Leave blank to keep existing files.
                @else
                    Upload clear images. Documents are stored securely and reviewed by our team.
                @endif
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Aadhaar Front {{ !empty($isReapply) ? '' : '*' }}</label>
                    <input type="file" name="aadhaar_front" accept="image/jpeg,image/png,image/jpg" class="form-input file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-amber-500/20 file:text-amber-200" {{ empty($isReapply) ? 'required' : '' }}>
                </div>
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Aadhaar Back {{ !empty($isReapply) ? '' : '*' }}</label>
                    <input type="file" name="aadhaar_back" accept="image/jpeg,image/png,image/jpg" class="form-input file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-amber-500/20 file:text-amber-200" {{ empty($isReapply) ? 'required' : '' }}>
                </div>
                <div>
                    <label class="text-gray-400 text-sm mb-1 block">Shop / Selfie Photo {{ !empty($isReapply) ? '' : '*' }}</label>
                    <input type="file" name="shop_photo" accept="image/jpeg,image/png,image/jpg" class="form-input file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-amber-500/20 file:text-amber-200" {{ empty($isReapply) ? 'required' : '' }}>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-gold w-full py-4 text-base">
            {{ !empty($isReapply) ? 'Resubmit Application' : 'Submit Stall Application' }}
        </button>
        <p class="text-center text-gray-500 text-xs">By submitting you agree to seller terms. Status will be <strong class="text-amber-300">pending</strong> until admin approval.</p>
    </form>
</div>
@endsection
