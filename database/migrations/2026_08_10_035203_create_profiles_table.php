<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Setiap user hanya boleh punya satu profile (relasi one-to-one).
     * Melengkapi profile = syarat user terdaftar sebagai "anggota"
     * sehingga bisa melakukan peminjaman/sewa unit.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone');
            $table->text('address');
            $table->string('identity_number')->comment('NIK / No. KTP');
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
