<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StallSettingsController extends Controller
{
    public function edit()
    {
        $stall = auth('seller')->user()->stall;

        return view('seller.storefront', compact('stall'));
    }

    public function update(Request $request)
    {
        $stall = auth('seller')->user()->stall;
        abort_unless($stall && $stall->isApproved(), 403);

        $data = $request->validate([
            'name'        => 'required|string|max:120',
            'description' => 'required|string|max:2000',
            'phone'       => 'nullable|string|max:20',
            'address'     => 'nullable|string|max:500',
            'logo'        => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'banner'      => 'nullable|image|mimes:jpeg,jpg,png,webp|max:6144',
        ]);

        if ($request->hasFile('logo')) {
            if ($stall->logo && ! str_starts_with($stall->logo, 'http')) {
                Storage::disk('public')->delete($stall->logo);
            }
            $data['logo'] = $request->file('logo')->store("stalls/{$stall->id}", 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('banner')) {
            if ($stall->banner && ! str_starts_with($stall->banner, 'http')) {
                Storage::disk('public')->delete($stall->banner);
            }
            $data['banner'] = $request->file('banner')->store("stalls/{$stall->id}", 'public');
        } else {
            unset($data['banner']);
        }

        $stall->update($data);

        return back()->with('success', 'Storefront updated successfully.');
    }
}
