<?php

namespace App\Services\Catalog;

class CatalogImagePool
{
    private array $globalUsed = [];

    public function url(string $poolKey, int $index, string $size = 'w=600'): string
    {
        $pool = config("catalog_images.{$poolKey}", []);
        if (empty($pool)) {
            $pool = config('catalog_images.women_kurta', ['1183266']);
        }

        $id = $pool[$index % count($pool)];
        $attempts = 0;
        while (isset($this->globalUsed[$id]) && $attempts < count($pool)) {
            $index++;
            $id = $pool[$index % count($pool)];
            $attempts++;
        }
        $this->globalUsed[$id] = true;

        return "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&{$size}";
    }

    public function pair(string $poolKey, int $index): array
    {
        return [
            $this->url($poolKey, $index * 2),
            $this->url($poolKey, $index * 2 + 1),
        ];
    }
}
