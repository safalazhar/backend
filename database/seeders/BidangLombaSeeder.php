<?php

namespace Database\Seeders;

use App\Support\RekognisiCatalog;
use Illuminate\Database\Seeder;

class BidangLombaSeeder extends Seeder
{
    public function run(): void
    {
        RekognisiCatalog::syncBidangs(deactivateMissing: false);
    }
}
