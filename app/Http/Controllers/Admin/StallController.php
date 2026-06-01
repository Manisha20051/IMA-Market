<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StallController extends Controller
{
    public function applications(Request $request)
    {
        $query = Stall::with('owner')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $stalls = $query->paginate(20)->withQueryString();
        $pendingCount = Stall::where('status', Stall::STATUS_PENDING)->count();

        return view('admin.stalls.index', compact('stalls', 'pendingCount'));
    }

    public function verified(Request $request)
    {
        $stalls = Stall::approved()->with('owner')->latest('approved_at')->paginate(20);
        $pendingCount = Stall::where('status', Stall::STATUS_PENDING)->count();

        return view('admin.stalls.index', compact('stalls', 'pendingCount') + ['verifiedOnly' => true]);
    }

    public function show(Stall $stall)
    {
        $stall->load('owner', 'products');

        return view('admin.stalls.show', compact('stall'));
    }

    public function approve(Stall $stall)
    {
        DB::transaction(function () use ($stall) {
            $stall->update([
                'status'      => Stall::STATUS_APPROVED,
                'verified'    => true,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            $owner = $stall->owner;
            $owner->update([
                'role'     => User::ROLE_SELLER,
                'stall_id' => $stall->id,
            ]);
        });

        Cache::forget('super-admin.dashboard.stats');
        SecurityLog::record('seller_application_approved', request(), $stall, ['owner_id' => $stall->owner_id]);

        return back()->with('success', "Stall \"{$stall->name}\" approved. Seller can now manage products.");
    }

    public function reject(Request $request, Stall $stall)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        DB::transaction(function () use ($stall, $request) {
            $stall->update([
                'status'           => Stall::STATUS_REJECTED,
                'verified'         => false,
                'rejection_reason' => $request->rejection_reason,
                'approved_at'      => null,
            ]);

            $owner = $stall->owner;
            if ($owner) {
                $owner->update([
                    'role'     => User::ROLE_CUSTOMER,
                    'stall_id' => null,
                ]);
            }
        });

        Cache::forget('super-admin.dashboard.stats');
        SecurityLog::record('seller_application_rejected', $request, $stall, ['owner_id' => $stall->owner_id]);

        return back()->with('success', 'Stall application rejected. Seller has been notified on their status page.');
    }

    public function document(Stall $stall, string $document): StreamedResponse
    {
        $path = $stall->{$document};
        abort_unless($path, 404);

        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404);

        SecurityLog::record('seller_document_viewed', request(), $stall, ['document' => $document]);

        return Storage::disk($disk)->response($path);
    }
}
