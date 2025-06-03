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
    protected $description = 'Kirim notifikasi H-3 dan Hari H ke penitip';

    public function handle()
    {
        $today = Carbon::today();
        $h3 = $today->copy()->addDays(3);

        $barangH3 = Barang::whereDate('tanggal_akhir', $h3)->get();
        $barangHariH = Barang::whereDate('tanggal_akhir', $today)->get();

        foreach ([$barangH3, $barangHariH] as $index => $barangList) {
            $pesan = $index === 0 ? "H-3 masa titip berakhir" : "Hari ini masa titip Anda berakhir";
            foreach ($barangList as $barang) {
                $token = $barang->penitip->fcm_token ?? null;
                if ($token) {
                    self::sendNotification($token, 'Peringatan Masa Titip', "$pesan untuk barang: {$barang->nama_barang}");
                }
            }
        }

        $this->info('Notifikasi berhasil dikirim.');
    }

    public static function sendNotification($token, $title, $body)
    {
        $credentialsPath = storage_path('app/firebase-service-account.json');

        $client = new \Google_Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'android' => [
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'priority' => 'high',
                        'sound' => 'default',
                        'default_sound' => true,
                        'visibility' => 'public',
                    ],
                ],
            ]
        ];

        $response = Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        if ($response->failed()) {
            Log::error("❌ Gagal kirim FCM: " . $response->body());
        } else {
            Log::info("✅ FCM sent to $token: " . $response->body());
        }

        return $response;
    }
}