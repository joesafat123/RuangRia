<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status pembayaran dicatat manual oleh admin (pembayaran sewa terjadi
     * offline/transfer di luar sistem — bukan payment gateway online).
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->enum('payment_status', ['belum_bayar', 'sudah_bayar'])->default('belum_bayar')->after('fine_amount');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'paid_at']);
        });
    }
};
