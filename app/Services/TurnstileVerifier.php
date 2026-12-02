<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TurnstileVerifier
{
    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        $secret = trim((string) config('services.turnstile.secret_key'));

        if ($secret === '') {
            return app()->isLocal();
        }

        if (! filled($token)) {
            return false;
        }

        $response = Http::asForm()
            ->timeout(10)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', array_filter([
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]));

        return $response->successful() && (bool) $response->json('success', false);
    }
}
