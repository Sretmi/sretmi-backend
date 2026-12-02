<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GeminiAtsAnalyzer
{
    /** @var array<int, string> */
    private const FALLBACK_MODELS = [
        'gemini-3.8-flash',
        'gemini-3.7-flash',
        'gemini-3.6-flash',
        'gemini-3.5-flash-lite',
    ];

    /**
     * @return array{
     *     ats_score: int,
     *     summary: string,
     *     matching_keywords: array<int, string>,
     *     missing_keywords: array<int, string>,
     *     formatting_notes: array<int, string>,
     *     recommendations: array<int, string>,
     *     model_used: string
     * }
     */
    public function analyze(string $cvPath, string $jobDescription): array
    {
        $prompt = <<<PROMPT
You are a strict, practical technical recruiter and ATS (Applicant Tracking System) evaluator.
Analyze the attached PDF resume against the following target job description.
Return ONLY valid JSON matching this exact structure:
{
  "ats_score": <integer 0-100>,
  "summary": "<concise 2-3 sentence assessment>",
  "matching_keywords": ["<keyword>", ...],
  "missing_keywords": ["<keyword>", ...],
  "formatting_notes": ["<ATS readability or layout observation>", ...],
  "recommendations": ["<specific actionable bullet-point improvement>", ...]
}

Target Job Description:
{$jobDescription}
PROMPT;

        $result = $this->requestPdfJson($cvPath, $prompt);
        $decoded = $result['data'];

        if (! isset($decoded['ats_score'])) {
            throw new RuntimeException('Gemini API returned an unexpected JSON response.');
        }

        return [
            'ats_score' => (int) max(0, min(100, (int) $decoded['ats_score'])),
            'summary' => (string) ($decoded['summary'] ?? ''),
            'matching_keywords' => array_values(array_map('strval', (array) ($decoded['matching_keywords'] ?? []))),
            'missing_keywords' => array_values(array_map('strval', (array) ($decoded['missing_keywords'] ?? []))),
            'formatting_notes' => array_values(array_map('strval', (array) ($decoded['formatting_notes'] ?? []))),
            'recommendations' => array_values(array_map('strval', (array) ($decoded['recommendations'] ?? []))),
            'model_used' => $result['model'],
        ];
    }

    /**
     * @return array{
     *     summary_en: string,
     *     summary_tr: string,
     *     skills: array<int, string>,
     *     model_used: string
     * }
     */
    public function extractCvDraft(string $cvPath): array
    {
        $prompt = <<<'PROMPT'
Read the attached PDF resume and extract a clean professional summary (both in English and in Turkish) plus a concise list of technical skills.
Return ONLY valid JSON matching this exact structure:
{
  "summary_en": "<3-4 sentence ATS-friendly professional summary in English based strictly on the resume>",
  "summary_tr": "<3-4 sentence ATS-friendly professional summary in Turkish based strictly on the resume>",
  "skills": ["<skill 1>", "<skill 2>", ...]
}
PROMPT;

        $result = $this->requestPdfJson($cvPath, $prompt);
        $decoded = $result['data'];

        return [
            'summary_en' => trim((string) ($decoded['summary_en'] ?? '')),
            'summary_tr' => trim((string) ($decoded['summary_tr'] ?? '')),
            'skills' => array_values(array_filter(array_map(
                static fn (mixed $item): string => trim((string) $item),
                (array) ($decoded['skills'] ?? []),
            ))),
            'model_used' => $result['model'],
        ];
    }

    /**
     * @return array{data: array<string, mixed>, model: string}
     */
    private function requestPdfJson(string $cvPath, string $prompt): array
    {
        set_time_limit(90);

        $apiKey = (string) config('services.gemini.api_key');
        $primaryModel = trim((string) config('services.gemini.model', 'gemini-3.8-flash'));

        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY is not configured in .env.');
        }

        if (! Storage::disk('public')->exists($cvPath)) {
            throw new RuntimeException('Active CV PDF file was not found in storage.');
        }

        $pdfBytes = Storage::disk('public')->get($cvPath);
        $base64Pdf = base64_encode($pdfBytes);

        $models = array_values(array_unique(array_filter([
            $primaryModel,
            ...self::FALLBACK_MODELS,
        ])));

        $lastError = 'Gemini API request failed.';

        foreach ($models as $model) {
            try {
                $response = Http::connectTimeout(5)
                    ->timeout(15)
                    ->acceptJson()
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'inline_data' => [
                                            'mime_type' => 'application/pdf',
                                            'data' => $base64Pdf,
                                        ],
                                    ],
                                    [
                                        'text' => $prompt,
                                    ],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                            'temperature' => 0.2,
                        ],
                    ]);
            } catch (ConnectionException $e) {
                $lastError = "Model {$model} timed out: ".$e->getMessage();

                continue;
            }

            if (in_array($response->status(), [429, 503], true)) {
                $lastError = "Model {$model} unavailable (HTTP {$response->status()}): ".($response->json('error.message') ?? 'High demand');

                continue;
            }

            if ($response->failed()) {
                throw new RuntimeException("Gemini API error on {$model} (HTTP {$response->status()}): ".($response->json('error.message') ?? 'Request failed'));
            }

            $text = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
            $decoded = json_decode($text, true);

            if (! is_array($decoded)) {
                throw new RuntimeException("Gemini API ({$model}) returned an unexpected JSON response.");
            }

            return [
                'data' => $decoded,
                'model' => $model,
            ];
        }

        throw new RuntimeException("All Gemini fallback models are currently busy. Last error: {$lastError}");
    }
}
