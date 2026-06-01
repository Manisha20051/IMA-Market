<?php

namespace App\Console\Commands;

use App\Services\ProductTaggingService;
use Illuminate\Console\Command;

class EnrichProductTags extends Command
{
    protected $signature = 'products:enrich-tags';

    protected $description = 'Auto-tag products with product_type, subcategory, style, and visual search tags';

    public function handle(ProductTaggingService $tagging): int
    {
        $count = $tagging->enrichAll();
        $this->info("Enriched {$count} products.");

        return self::SUCCESS;
    }
}
