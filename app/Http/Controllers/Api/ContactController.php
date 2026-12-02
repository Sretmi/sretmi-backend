<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceived;
use App\Services\TurnstileVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request, TurnstileVerifier $turnstile): JsonResponse
    {
        $requiresTurnstile = ! app()->isLocal() || filled(config('services.turnstile.secret_key'));

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'turnstile_token' => $requiresTurnstile ? ['required', 'string'] : ['nullable', 'string'],
        ]);

        if (! $turnstile->verify($validated['turnstile_token'] ?? null, $request->ip())) {
            return response()->json([
                'message' => 'Human verification failed. Please try again.',
                'errors' => [
                    'turnstile_token' => ['Turnstile verification failed.'],
                ],
            ], 422);
        }

        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 512),
        ]);

        if (filled(config('services.discord.webhook_url'))) {
            try {
                Notification::route('discord', 'contact')->notify(new ContactMessageReceived($contactMessage));
                $contactMessage->forceFill(['notified_at' => now()])->save();
            } catch (Throwable) {
                Log::warning('Discord contact notification delivery failed.', [
                    'contact_message_id' => $contactMessage->id,
                ]);
            }
        }

        return response()->json([
            'status' => 'ok',
            'message' => 'Your message has been received.',
        ], 201);
    }
}
