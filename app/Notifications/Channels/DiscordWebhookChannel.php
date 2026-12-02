<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DiscordWebhookChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $webhookUrl = trim((string) config('services.discord.webhook_url'));

        if ($webhookUrl === '' || ! method_exists($notification, 'toDiscord')) {
            return;
        }

        $payload = $notification->toDiscord($notifiable);

        $response = Http::timeout(10)
            ->acceptJson()
            ->post($webhookUrl, $payload);

        if ($response->failed()) {
            throw new RuntimeException('Discord webhook delivery failed (HTTP '.$response->status().').');
        }
    }
}
