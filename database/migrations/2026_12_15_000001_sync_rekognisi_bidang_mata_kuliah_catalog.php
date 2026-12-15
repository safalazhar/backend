<?php

use App\Support\RekognisiCatalog;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        RekognisiCatalog::syncAll(deactivateMissing: true);
    }

    public function down(): void
    {
        // Master data synchronization preserves historical foreign-key references intentionally.
    }
};
