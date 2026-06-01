<?php

namespace App\Http\Controllers;

use App\Models\Stall;
use App\Models\StallReview;
use Illuminate\Http\Request;

class StallReviewController extends Controller
{
    public function store(string $slug, Request $request)
    {
        $stall = Stall::public()->where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        StallReview::updateOrCreate(
            ['stall_id' => $stall->id, 'user_id' => auth()->id()],
            $data
        );

        $stall->recalculateRating();

        return back()->with('success', 'Thank you for reviewing this stall.');
    }
}
