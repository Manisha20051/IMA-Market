<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class GstService
{
    /** Default GST by product type / category slug hints. */
    public function defaultRateForProduct(Product $product): float
    {
        if ($product->gst_percentage > 0) {
            return (float) $product->gst_percentage;
        }

        $slug = strtolower($product->category?->slug ?? '');
        $parent = strtolower($product->category?->parent?->slug ?? '');
        $type = strtolower($product->product_type ?? '');

        if (str_contains($slug, 'electronics') || str_contains($parent, 'electronics')
            || in_array($type, ['phone', 'laptop', 'electronics', 'headphones'], true)) {
            return 18.0;
        }

        if (str_contains($slug, 'beauty') || str_contains($parent, 'beauty')) {
            return 18.0;
        }

        // Fashion apparel — GST 5% (≤ ₹1000) or 12% (higher value) per Indian norms; use price band
        $price = (float) ($product->sale_price ?? $product->price);
        if ($price <= 1000) {
            return 5.0;
        }

        return 12.0;
    }

    /**
     * @param  Collection<int, object{product: Product, quantity: int, line_total: float}>  $lines
     * @return array{subtotal: float, gst_total: float, breakdown: array}
     */
    public function calculateForLines(Collection $lines): array
    {
        $subtotal = 0.0;
        $gstTotal = 0.0;
        $breakdown = [];

        foreach ($lines as $line) {
            $product = $line->product;
            $qty = (int) $line->quantity;
            $lineTotal = (float) $line->line_total; // This is the total INCLUSIVE of GST
            $rate = $this->defaultRateForProduct($product);
            
            // Extract GST instead of adding it
            $baseTotal = $lineTotal / (1 + ($rate / 100));
            $gstAmount = round($lineTotal - $baseTotal, 2);

            $subtotal += round($baseTotal, 2);
            $gstTotal += $gstAmount;

            $breakdown[] = [
                'product_id'     => $product->id,
                'gst_percentage' => $rate,
                'gst_amount'     => $gstAmount,
                'line_total'     => $lineTotal,
            ];
        }

        return [
            'subtotal'  => round($subtotal, 2),
            'gst_total' => round($gstTotal, 2),
            'breakdown' => $breakdown,
        ];
    }
}
