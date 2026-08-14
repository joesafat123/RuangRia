<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buku besar (ledger) transaksi peminjaman yang saling berantai (hash chain).
     * Setiap baris menyimpan hash dari data + hash baris sebelumnya, mirip cara
     * kerja blockchain sederhana — kalau ada baris riwayat yang diubah manual
     * lewat database, rantai hash-nya akan langsung tidak cocok saat diverifikasi.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event'); // loan_created | loan_returned
            $table->json('payload');
            $table->string('prev_hash', 64)->nullable();
            $table->string('hash', 64);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
