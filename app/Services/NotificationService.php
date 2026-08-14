<?php

namespace App\Services;

use App\Models\InternalNotification;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Kirim notifikasi ke satu user (atau broadcast ke semua admin jika $user = null).
     * Kalau WA_API_URL & WA_API_KEY sudah diisi di .env, dicoba kirim WhatsApp asli.
     * Kalau tidak dikonfigurasi ATAU pengiriman gagal (mis. tidak ada internet),
     * otomatis jatuh ke notifikasi internal supaya alurnya tetap bisa didemokan lokal.
     */
    public static function send(?User $user, string $type, string $title, string $body, ?int $loanId = null): void
    {
        $channel = 'internal';

        if ($user && self::waConfigured() && $user->profile?->phone) {
            $sent = self::trySendWhatsApp($user->profile->phone, $title."\n".$body);
            if ($sent) {
                $channel = 'whatsapp';
            }
        }

        InternalNotification::create([
            'user_id' => $user?->id,
            'loan_id' => $loanId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'channel_used' => $channel,
        ]);
    }

    /**
     * Broadcast ke SEMUA admin (dicatat satu notifikasi per admin supaya
     * masing-masing bisa menandai "sudah dibaca" secara independen).
     */
    public static function sendToAdmins(string $type, string $title, string $body, ?int $loanId = null): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            InternalNotification::create([
                'user_id' => $admin->id,
                'loan_id' => $loanId,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'channel_used' => 'internal',
            ]);
        }
    }

    private static function waConfigured(): bool
    {
        return filled(config('services.whatsapp.url')) && filled(config('services.whatsapp.token'));
    }

    private static function trySendWhatsApp(string $phone, string $message): bool
    {
        try {
            $response = Http::timeout(5)
                ->withToken(config('services.whatsapp.token'))
                ->post(config('services.whatsapp.url'), [
                    'target' => $phone,
                    'message' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim WhatsApp, fallback ke notifikasi internal: '.$e->getMessage());

            return false;
        }
    }
}
