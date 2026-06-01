<?php

namespace App\Http\Controllers;

use App\Models\Stall;
use Illuminate\Http\Request;

class StallFollowController extends Controller
{
    public function toggle(string $slug, Request $request)
    {
        $stall = Stall::public()->where('slug', $slug)->firstOrFail();

        $exists = $stall->followers()->where('user_id', auth()->id())->exists();

        if ($exists) {
            $stall->followers()->detach(auth()->id());
        } else {
            $stall->followers()->attach(auth()->id());
        }

        $stall->syncFollowerCount();

        if ($request->expectsJson()) {
            return response()->json([
                'following'      => ! $exists,
                'follower_count' => $stall->fresh()->follower_count,
            ]);
        }

        return back()->with('success', $exists ? 'Unfollowed stall.' : 'You are now following this stall.');
    }
}
