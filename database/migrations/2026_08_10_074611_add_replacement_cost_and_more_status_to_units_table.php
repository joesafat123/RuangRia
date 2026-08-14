<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - replacement_cost: estimasi nilai ganti unit, dipakai untuk hitung denda
     *   kerusakan/kehilangan saat validasi pengembalian.
     * - status ditambah 'rusak' & 'hilang' -> saat unit ditandai begitu, otomatis
     *   tidak muncul lagi di daftar unit "tersedia" (stok efektif berkurang)
     *   sampai admin memulihkannya manual.
     */
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->decimal('replacement_cost', 12, 2)->default(0)->after('price_per_day');
        });

        DB::statement("ALTER TABLE units MODIFY COLUMN status ENUM('tersedia','disewa','perbaikan','rusak','hilang') NOT NULL DEFAULT 'tersedia'");
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('replacement_cost');
        });

        DB::statement("ALTER TABLE units MODIFY COLUMN status ENUM('tersedia','disewa','perbaikan') NOT NULL DEFAULT 'tersedia'");
    }
};
