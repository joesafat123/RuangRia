<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tema acara ulang tahun, dikelompokkan berdasarkan rentang usia perayaan
     * (berbeda dari `categories` yang mengelompokkan jenis barang dekorasi).
     * Satu unit bisa relevan untuk banyak tema lewat pivot `theme_unit`.
     */
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->enum('age_group', ['balita', 'anak', 'remaja', 'dewasa']);
            $table->string('group_label')->nullable()->comment('Sub-kelompok, mis. "Dunia Hewan & Alam"');
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
