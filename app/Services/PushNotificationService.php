<?php

namespace App\Services;

use Pusher\PushNotifications\PushNotifications;

class PushNotificationService
{
    protected $beamsClient;

    public function __construct()
    {
        $this->beamsClient = new PushNotifications([
            "instanceId" => config('services.pusher_beams.instance_id'),
            "secretKey" => config('services.pusher_beams.secret_key'),
        ]);
    }

    public function sendNotification($interests, $title, $body)
    {
        return $this->beamsClient->publishToInterests(
            $interests,
            [
                "web" => [
                    "notification" => [
                        "title" => $title,
                        "body" => $body,
                    ],
                ],
            ]
        );
    }
}
