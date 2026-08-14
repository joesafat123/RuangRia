<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pivot table: satu unit bisa memiliki banyak kategori,
     * satu kategori bisa dimiliki banyak unit.
     */
    public function up(): void
    {
        Schema::create('category_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['unit_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_unit');
    }
};
