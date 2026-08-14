<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Notifikasi internal (fallback jika WhatsApp gateway tidak dikonfigurasi
     * atau tidak ada koneksi internet) — tetap tercatat & bisa dilihat via lonceng notifikasi.
     */
    public function up(): void
    {
        Schema::create('internal_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete()
                ->comment('null = broadcast ke semua admin');
            $table->foreignId('loan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type'); // reminder_due | overdue_alert
            $table->string('title');
            $table->text('body');
            $table->string('channel_used')->default('internal'); // internal | whatsapp
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_notifications');
    }
};
