<?php

namespace Database\Seeders;

use App\Services\ShowcaseCatalog;
use Illuminate\Database\Seeder;

class ShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        app(ShowcaseCatalog::class)->sync();
    }
}
