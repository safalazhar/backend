<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $demoPengajuanIds = DB::table('pengajuan')
            ->where('link_sertifikat', 'https://simpresma.unej.ac.id/demo/Sertifikat_Bukti_Tahapan.pdf')
            ->pluck('id');

        if ($demoPengajuanIds->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($demoPengajuanIds): void {
            DB::table('pengajuan_mata_kuliah')
                ->whereIn('pengajuan_id', $demoPengajuanIds)
                ->delete();

            DB::table('pengajuan_histories')
                ->whereIn('pengajuan_id', $demoPengajuanIds)
                ->delete();

            DB::table('pengajuan')
                ->whereIn('id', $demoPengajuanIds)
                ->delete();
        });
    }

    public function down(): void
    {
        // Demo submission fixtures are intentionally not restored on rollback.
    }
};
