<?php

namespace App\Services;

use Google\Client;
use Illuminate\Support\Facades\Http;

class FirebaseService
{
    private $client;

    public function __construct()
    {
        // pake service account JSON yang udah kamu taruh di storage
        $this->client = new Client();
        $this->client->setAuthConfig(storage_path('app/firebase/service-account.json'));
        $this->client->addScope('https://www.googleapis.com/auth/firebase.messaging');
    }

    private function getAccessToken()
    {
        if ($this->client->isAccessTokenExpired()) {
            $this->client->fetchAccessTokenWithAssertion();
        }
        return $this->client->getAccessToken()['access_token'];
    }

    public function sendNotification($deviceToken, $title, $body)
    {
        $projectId = config('services.fcm.project_id'); 

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $message = [
            "message" => [
                "token" => $deviceToken,
                "notification" => [
                    "title" => $title,
                    "body"  => $body,
                ],
            ],
        ];

        $response = Http::withToken($this->getAccessToken())
            ->post($url, $message);

        return $response->json();
    }

    public function sendToToken(string $token, string $title, string $body, string $type = 'general')
    {
        if (!$token) return;
        $projectId = config('services.fcm.project_id'); 
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $accessToken = $this->getAccessToken();

        Http::withToken($accessToken)->post($url, [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => $title,
                    "body" => $body,
                ],
                "data" => [
                    "type" => $type,
                ]
            ]
        ]);
    }

    public function sendToMany(array $tokens, string $title, string $body, string $type = 'general')
    {
        if (empty($tokens)) return [];

        $projectId = config('services.fcm.project_id'); 
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $accessToken = $this->getAccessToken();

        // collect semua request
        $responses = Http::pool(function ($pool) use ($tokens, $url, $accessToken, $title, $body, $type) {
            foreach ($tokens as $token) {
                $pool->withToken($accessToken)->post($url, [
                    "message" => [
                        "token" => $token,
                        "notification" => [
                            "title" => $title,
                            "body"  => $body,
                        ],
                        "data" => [
                            "type" => $type,
                        ]
                    ]
                ]);
            }
        });

        // mapping hasilnya biar lebih gampang dicek
        return array_map(function ($response) {
            return $response->json();
        }, $responses);
    }


}
