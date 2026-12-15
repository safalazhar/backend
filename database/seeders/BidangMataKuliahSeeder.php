<?php

namespace Database\Seeders;

use App\Support\RekognisiCatalog;
use Illuminate\Database\Seeder;

class BidangMataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        RekognisiCatalog::syncMappings(deactivateMissing: false);
    }
}
