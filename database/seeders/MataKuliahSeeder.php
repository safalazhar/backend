<?php

namespace Database\Seeders;

use App\Support\RekognisiCatalog;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        RekognisiCatalog::syncCourses(deactivateMissing: false);
    }
}
