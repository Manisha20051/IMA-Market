<?php

namespace App\Http\Controllers;

use App\Services\VisualSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class VisualSearchController extends Controller
{
    public function __construct(
        private VisualSearchService $visualSearch
    ) {}

    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:10240',
            'hint'  => 'nullable|string|in:' . implode(',', array_keys(config('visual_search.super_types', []))),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('image')
                    ?: 'Invalid image. Upload JPG, PNG, or WEBP under 10MB.',
            ], 422);
        }

        try {
            $file = $request->file('image');
            $detection = $this->visualSearch->analyze($file, $request->input('hint'));
            $result = $this->visualSearch->search($detection);

            Log::info('VisualSearch', [
                'super_type' => $detection['super_type'],
                'confidence' => $detection['confidence_percent'],
                'count'      => $result['products']->count(),
                'low_conf'   => $result['low_confidence'],
            ]);

            $products = $result['products'];

            return response()->json([
                'success'            => true,
                'category'           => $detection['label'],
                'super_type'         => $detection['super_type'],
                'colors'             => $detection['colors'],
                'signals'            => $detection['keywords'],
                'confidence'         => $detection['confidence'],
                'confidence_percent' => $detection['confidence_percent'],
                'count'              => $products->count(),
                'low_confidence'     => $result['low_confidence'],
                'message'            => $result['message'],
                'products'           => $products->map(fn ($p) => [
                    'id'                 => $p->id,
                    'name'               => $p->name,
                    'slug'               => $p->slug,
                    'thumbnail'          => $p->display_image,
                    'hover_image'        => $p->display_hover_image,
                    'price'              => (float) ($p->sale_price ?? $p->price),
                    'original_price'     => (float) $p->price,
                    'discount_percent'   => (int) $p->discount_percent,
                    'rating'             => (float) $p->rating,
                    'review_count'       => (int) $p->review_count,
                    'brand'              => $p->brand?->name,
                    'category'           => $p->category?->name,
                    'category_slug'      => $p->category?->slug,
                    'url'                => route('products.show', $p->slug),
                    'is_new_arrival'     => (bool) $p->is_new_arrival,
                    'is_trending'        => (bool) $p->is_trending,
                    'match_score'        => (int) ($p->_score ?? 0),
                    'match_percent'      => (int) ($p->_match_percent ?? 0),
                    'is_best_match'      => (bool) ($p->_is_best_match ?? false),
                    'tags'               => array_slice($p->tags ?? [], 0, 4),
                    'dominant_color'     => $p->dominant_color,
                ]),
            ]);
        } catch (\Throwable $e) {
            Log::error('VisualSearch exception', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Search failed. Please try another image.',
            ], 500);
        }
    }
}
