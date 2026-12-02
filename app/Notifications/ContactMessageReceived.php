<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Notifications\Channels\DiscordWebhookChannel;
use Illuminate\Notifications\Notification;

class ContactMessageReceived extends Notification
{
    public function __construct(
        private readonly ContactMessage $contactMessage,
    ) {}

    /**
     * @return array<int, class-string>
     */
    public function via(object $notifiable): array
    {
        return [DiscordWebhookChannel::class];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDiscord(object $notifiable): array
    {
        return [
            'embeds' => [
                [
                    'title' => 'New Contact Message — sretmi.com',
                    'color' => 0xD64527,
                    'fields' => [
                        [
                            'name' => 'Name',
                            'value' => $this->contactMessage->name,
                            'inline' => true,
                        ],
                        [
                            'name' => 'Email',
                            'value' => $this->contactMessage->email,
                            'inline' => true,
                        ],
                        [
                            'name' => 'Message',
                            'value' => mb_substr($this->contactMessage->message, 0, 1000),
                            'inline' => false,
                        ],
                    ],
                    'timestamp' => $this->contactMessage->created_at?->toIso8601String(),
                ],
            ],
        ];
    }
}
