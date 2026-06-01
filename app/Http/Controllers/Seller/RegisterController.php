<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            $stallCategories = config('marketplace.stall_categories', []);

            return view('seller.apply', [
                'stallCategories' => $stallCategories,
                'isPlatformAdmin' => true,
            ]);
        }

        if ($user?->isSeller() && $user->stall?->isApproved()) {
            return redirect()->route('seller.dashboard');
        }

        $ownedStall = $user?->ownedStall;

        if ($ownedStall?->status === Stall::STATUS_PENDING) {
            return redirect()->route('seller.pending');
        }

        if ($ownedStall?->status === Stall::STATUS_APPROVED && $ownedStall->verified) {
            if ($user && ($user->role !== User::ROLE_SELLER || $user->stall_id !== $ownedStall->id)) {
                $user->update([
                    'role' => User::ROLE_SELLER,
                    'stall_id' => $ownedStall->id,
                ]);
            }
            return redirect()->route('seller.dashboard');
        }

        $stallCategories = config('marketplace.stall_categories', []);

        return view('seller.apply', [
            'stallCategories'   => $stallCategories,
            'isPlatformAdmin'   => false,
            'isReapply'         => $ownedStall?->status === Stall::STATUS_REJECTED,
            'existingStall'     => $ownedStall,
            'loggedInApplicant' => (bool) $user,
        ]);
    }

    public function store(Request $request)
    {
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Platform admin accounts cannot register as sellers.');
        }

        if (auth()->check() && auth()->user()->isSeller() && auth()->user()->stall?->isApproved()) {
            return redirect()->route('seller.dashboard');
        }

        $user = auth()->user();
        $existingStall = $user?->ownedStall;
        $isReapply = $existingStall?->status === Stall::STATUS_REJECTED;
        $isLoggedInApplicant = (bool) $user;

        $rules = [
            'stall_name'     => 'required|string|max:120',
            'stall_category' => 'required|string|max:80',
            'address'        => 'required|string|max:500',
            'aadhaar_front'  => ($isReapply ? 'nullable' : 'required') . '|image|mimes:jpeg,jpg,png|max:5120',
            'aadhaar_back'   => ($isReapply ? 'nullable' : 'required') . '|image|mimes:jpeg,jpg,png|max:5120',
            'shop_photo'     => ($isReapply ? 'nullable' : 'required') . '|image|mimes:jpeg,jpg,png|max:5120',
        ];

        if ($isLoggedInApplicant && ! $isReapply) {
            if ($existingStall?->status === Stall::STATUS_PENDING) {
                return redirect()->route('seller.pending');
            }

            if ($existingStall) {
                return back()->with('error', 'You already have a stall application on file.');
            }
        }

        if ($isReapply) {
            $rules['name']  = 'required|string|max:120';
            $rules['phone'] = 'required|string|max:20';
        } elseif (! $isLoggedInApplicant) {
            $rules += [
                'name'     => 'required|string|max:120',
                'email'    => 'required|email|unique:users,email',
                'phone'    => 'required|string|max:20',
                'password' => ['required', 'confirmed', Password::defaults()],
            ];
        }

        $validated = $request->validate($rules);

        if ($isReapply) {
            $this->updateRejectedApplication($request, $existingStall, $validated);
            SecurityLog::record('seller_application_resubmitted', $request, $existingStall);

            return redirect()->route('seller.pending', ['submitted' => 1])
                ->with('success', 'Application submitted successfully. Verification usually takes 24-48 hours.');
        }

        if ($isLoggedInApplicant) {
            $stall = $this->createStallForExistingUser($request, $user, $validated);
            SecurityLog::record('seller_application_submitted', $request, $stall);

            return redirect()->route('seller.pending', ['submitted' => 1])
                ->with('success', 'Application submitted successfully. Verification usually takes 24-48 hours.');
        }

        $aadhaarFront = $request->file('aadhaar_front')->store('verification/aadhaar', 'local');
        $aadhaarBack = $request->file('aadhaar_back')->store('verification/aadhaar', 'local');
        $shopPhoto = $request->file('shop_photo')->store('verification/shop', 'public');

        $stall = DB::transaction(function () use ($validated, $aadhaarFront, $aadhaarBack, $shopPhoto) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'phone'    => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role'     => User::ROLE_CUSTOMER,
            ]);

            $stall = Stall::create([
                'owner_id'      => $user->id,
                'name'          => $validated['stall_name'],
                'slug'          => Stall::uniqueSlug($validated['stall_name']),
                'category'      => $validated['stall_category'],
                'description'   => 'Welcome to ' . $validated['stall_name'] . ' on IMA MARKET.',
                'phone'         => $validated['phone'],
                'email'         => $validated['email'],
                'address'       => $validated['address'],
                'aadhaar_front' => $aadhaarFront,
                'aadhaar_back'  => $aadhaarBack,
                'shop_photo'    => $shopPhoto,
                'status'        => Stall::STATUS_PENDING,
                'verified'      => false,
            ]);

            event(new Registered($user));
            Auth::login($user);

            return $stall;
        });
        SecurityLog::record('seller_application_submitted', $request, $stall);

        return redirect()->route('seller.pending', ['submitted' => 1])
            ->with('success', 'Application submitted successfully. Verification usually takes 24-48 hours.');
    }

    public function pending(Request $request)
    {
        $stall = auth()->user()?->ownedStall;

        if (! $stall) {
            return redirect()->route('seller.apply')
                ->with('info', 'Submit a stall application to track your status.');
        }

        return view('seller.pending', [
            'stall'     => $stall,
            'submitted' => $request->boolean('submitted') || session('success'),
        ]);
    }

    private function createStallForExistingUser(Request $request, User $user, array $validated): Stall
    {
        $aadhaarFront = $request->file('aadhaar_front')->store('verification/aadhaar', 'local');
        $aadhaarBack = $request->file('aadhaar_back')->store('verification/aadhaar', 'local');
        $shopPhoto = $request->file('shop_photo')->store('verification/shop', 'public');

        $stall = Stall::create([
            'owner_id'      => $user->id,
            'name'          => $validated['stall_name'],
            'slug'          => Stall::uniqueSlug($validated['stall_name']),
            'category'      => $validated['stall_category'],
            'description'   => 'Welcome to ' . $validated['stall_name'] . ' on IMA MARKET.',
            'phone'         => $user->phone ?? $validated['phone'] ?? '',
            'email'         => $user->email,
            'address'       => $validated['address'],
            'aadhaar_front' => $aadhaarFront,
            'aadhaar_back'  => $aadhaarBack,
            'shop_photo'    => $shopPhoto,
            'status'        => Stall::STATUS_PENDING,
            'verified'      => false,
        ]);

        $user->update(['stall_id' => null, 'role' => User::ROLE_CUSTOMER]);

        return $stall;
    }

    private function updateRejectedApplication(Request $request, Stall $stall, array $validated): void
    {
        $data = [
            'name'             => $validated['stall_name'],
            'slug'             => Stall::uniqueSlug($validated['stall_name']),
            'category'         => $validated['stall_category'],
            'address'          => $validated['address'],
            'phone'            => $validated['phone'],
            'status'           => Stall::STATUS_PENDING,
            'verified'         => false,
            'rejection_reason' => null,
            'approved_at'      => null,
        ];

        if ($request->hasFile('aadhaar_front')) {
            if ($stall->aadhaar_front) {
                Storage::disk('local')->delete($stall->aadhaar_front);
                Storage::disk('public')->delete($stall->aadhaar_front);
            }
            $data['aadhaar_front'] = $request->file('aadhaar_front')->store('verification/aadhaar', 'local');
        }

        if ($request->hasFile('aadhaar_back')) {
            if ($stall->aadhaar_back) {
                Storage::disk('local')->delete($stall->aadhaar_back);
                Storage::disk('public')->delete($stall->aadhaar_back);
            }
            $data['aadhaar_back'] = $request->file('aadhaar_back')->store('verification/aadhaar', 'local');
        }

        if ($request->hasFile('shop_photo')) {
            if ($stall->shop_photo) {
                Storage::disk('public')->delete($stall->shop_photo);
            }
            $data['shop_photo'] = $request->file('shop_photo')->store('verification/shop', 'public');
        }

        DB::transaction(function () use ($stall, $data, $validated) {
            $stall->update($data);
            $stall->owner->update([
                'name'     => $validated['name'],
                'phone'    => $validated['phone'],
                'stall_id' => null,
                'role'     => User::ROLE_CUSTOMER,
            ]);
        });
    }
}
