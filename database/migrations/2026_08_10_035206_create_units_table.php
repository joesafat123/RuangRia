<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu unit = satu barang dekorasi fisik.
     * Nama unit boleh sama (mis. dua "Balon Foil Angka"), yang membedakan
     * adalah kode unit yang wajib unik.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Kode unit, wajib unik');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_per_day', 12, 2);
            $table->string('image')->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'perbaikan'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
