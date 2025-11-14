<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Barang;

class SendTitipNotifications extends Command
{
    protected $signature = 'notif:send-titip';
    protected $description = 'Kirim notifikasi H-3 dan Hari H ke penitip berdasarkan tanggal_akhir';

    public function handle()
    {
        Log::info('🔔 Memulai pengecekan notifikasi penitip...');

        $today = Carbon::today();           // Misalnya: 2025-07-03
        $h3 = $today->copy()->addDays(3);    // Misalnya: 2025-07-06

        // Debug semua barang & tanggal akhir-nya
        Barang::all()->each(function ($barang) {
            Log::info("📌 {$barang->nama_barang} - tanggal_akhir: {$barang->tanggal_akhir}");
        });

        // Karena tanggal_akhir adalah DATE, gunakan whereDate
        $barangHariH = Barang::whereDate('tanggal_akhir', $today)->get();
        $barangH3 = Barang::whereDate('tanggal_akhir', $h3)->get();

        Log::info("📦 Jumlah barang Hari H ({$today->toDateString()}): {$barangHariH->count()}");
        Log::info("📦 Jumlah barang H-3 ({$h3->toDateString()}): {$barangH3->count()}");

        $this->kirimNotifikasiUntukBarang($barangH3, "H-3 masa titip berakhir");
        $this->kirimNotifikasiUntukBarang($barangHariH, "Hari ini masa titip Anda berakhir");

        $this->info('✅ Notifikasi penitip berhasil diproses.');
    }

    private function kirimNotifikasiUntukBarang($barangList, $pesanDasar)
    {
        foreach ($barangList as $barang) {
            $token = $barang->penitip->fcm_token ?? null;

            if ($token) {
                $pesan = "{$pesanDasar} untuk barang: {$barang->nama_barang}";
                Log::info("📤 Mengirim notifikasi ke {$barang->penitip->nama_penitip} ({$token}) | {$pesan}");
                self::sendNotification($token, 'Peringatan Masa Titip', $pesan);
            } else {
                Log::warning("⚠️ Token FCM tidak tersedia untuk penitip barang: {$barang->nama_barang}");
            }
        }
    }

    // ==========================================================================================
    // == BLOK PERUBAHAN UNTUK FIREBASE NOTIFICATION (FCM)                                      ==
    // ==========================================================================================

    public static function sendNotification($token, $title, $body)
    {
        // 1. Ambil kredensial dari environment variable
        $credentialsJson = env('FIREBASE_CREDENTIALS');
        if (!$credentialsJson) {
            Log::error('FIREBASE_CREDENTIALS environment variable not set.');
            return;
        }

        // 2. Ubah JSON menjadi array
        $credentialsArray = json_decode($credentialsJson, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Gagal decode JSON dari FIREBASE_CREDENTIALS.');
            return;
        }

        // 3. Inisialisasi Google Client dengan array kredensial
        $client = new \Google_Client();
        $client->setAuthConfig($credentialsArray);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        // 4. Ambil access token dan Project ID
        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = $credentialsArray['project_id'] ?? null;
        if (!$projectId) {
            Log::error('project_id tidak ditemukan di dalam FIREBASE_CREDENTIALS.');
            return;
        }

        // 5. Siapkan payload notifikasi
        $payload = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'sound' => 'default',
                        'default_sound' => true,
                        'visibility' => 'public',
                    ],
                ],
            ]
        ];

        // 6. Kirim request ke FCM
        $response = Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        if ($response->failed()) {
            Log::error("❌ Gagal kirim FCM: " . $response->body());
        } else {
            Log::info("✅ FCM sent to $token: " . $response->body());
        }

        return $response;
    }

    // ==========================================================================================
    // == AKHIR BLOK PERUBAHAN                                                                 ==
    // ==========================================================================================
}