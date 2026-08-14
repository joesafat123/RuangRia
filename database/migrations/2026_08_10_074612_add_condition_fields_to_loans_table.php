<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Validasi kondisi barang saat pengembalian: admin menilai kondisi unit
     * (baik/rusak/hilang). Rusak/hilang otomatis menambah denda kerusakan
     * terpisah dari denda keterlambatan (fine_amount).
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->enum('condition', ['baik', 'rusak', 'hilang'])->nullable()->after('return_date');
            $table->text('condition_notes')->nullable()->after('condition');
            $table->unsignedInteger('condition_fine')->default(0)->after('fine_amount');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['condition', 'condition_notes', 'condition_fine']);
        });
    }
};
