<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AnalyticsController extends Controller
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|mediapartners|headless|phantom|selenium|puppeteer|playwright|lighthouse|pagespeed|curl|wget|python|httpie|postman|go-http-client|axios|node-fetch|ahrefs|semrush|mj12bot|dotbot|bingpreview|facebookexternalhit|discordbot|whatsapp|telegrambot|uptime|monitor|check/i';

    public function store(Request $request): Response
    {
        $validated = $request->validate([
            'event_type' => ['required', 'string', 'in:page_view,cv_view,cv_download'],
            'path' => ['required', 'string', 'max:255'],
            'locale' => ['nullable', 'string', 'in:en,tr'],
            'referrer' => ['nullable', 'string', 'max:255'],
        ]);

        $userAgent = (string) $request->userAgent();
        $isBot = $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;

        $clientIp = (string) ($request->header('CF-Connecting-IP') ?: $request->ip() ?: 'unknown');
        $visitorHash = hash('sha256', $clientIp.'|'.$userAgent.'|'.now()->toDateString().'|'.config('app.key'));

        $referrer = $this->sanitizeReferrer($validated['referrer'] ?? null);

        AnalyticsEvent::create([
            'event_type' => $validated['event_type'],
            'path' => '/'.ltrim($validated['path'], '/'),
            'locale' => $validated['locale'] ?? null,
            'referrer' => $referrer,
            'visitor_hash' => $visitorHash,
            'is_bot' => $isBot,
            'created_at' => now(),
        ]);

        return response()->noContent();
    }

    private function sanitizeReferrer(?string $referrer): ?string
    {
        if (! filled($referrer)) {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);

        if (is_string($host) && $host !== '') {
            if (in_array(strtolower($host), ['sretmi.com', 'www.sretmi.com', 'localhost', '127.0.0.1'], true)) {
                return null;
            }

            return mb_substr($host, 0, 255);
        }

        return mb_substr(trim($referrer), 0, 255);
    }
}
