<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmChannel
{
    public static function sendNotification($token, $title, $body)
    {
        $credentialsPath = storage_path('app/firebase-service-account.json');

        $client = new \Google_Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $accessToken = $client->fetchAccessTokenWithAssertion();

        $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];

        $response = Http::withToken($accessToken['access_token'])
        ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
            ],
        ]);

        // Logging setelah request berhasil
        Log::info("Mengirim ke: $token");
        Log::info("Judul: $title");
        Log::info("Body: $body");
        Log::info("Status FCM: " . $response->status());
        Log::info("Respon FCM: " . $response->body());

        return $response;

        return Http::withToken($accessToken['access_token'])
        ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'android' => [
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                    ]
                ]
            ]
        ]);
    }
}
