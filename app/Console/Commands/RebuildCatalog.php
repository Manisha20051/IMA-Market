<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RebuildCatalog extends Command
{
    protected $signature = 'catalog:rebuild {--seed-categories : Also re-run category and brand seeders}';

    protected $description = 'Purge and rebuild the product catalog with realistic data';

    public function handle(): int
    {
        if ($this->option('seed-categories')) {
            $this->call('db:seed', ['--class' => 'CategorySeeder']);
            $this->call('db:seed', ['--class' => 'BrandSeeder']);
        }

        $this->call('db:seed', ['--class' => 'CatalogSeeder']);
        $this->call('products:enrich-tags');

        $this->info('Catalog rebuild complete.');

        return self::SUCCESS;
    }
}
