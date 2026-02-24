<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ResendService
{
    protected string $base = 'https://api.resend.com';

    /**
     * Send using Resend API. Returns decoded JSON array on success.
     * Throws \RuntimeException on failure.
     */
    public function send(array $payload): array
    {
        $apiKey = config('services.resend.key') ?? env('RESEND_API_KEY');

        if (empty($apiKey)) {
            throw new \RuntimeException('RESEND_API_KEY not configured.');
        }

        $resp = Http::withToken($apiKey)
            ->acceptJson()
            ->post($this->base . '/email', $payload);

        // Log raw response for debugging (info level)
        Log::info('ResendService send status: ' . $resp->status() . ' body: ' . $resp->body());

        if (! $resp->successful()) {
            // attach some context and bubble up
            $msg = "Resend API error HTTP {$resp->status()}: " . $resp->body();
            throw new \RuntimeException($msg);
        }

        return $resp->json();
    }

    /**
     * Convenient helper to format attachment for Resend.
     */
    public function makeAttachment(string $filename, string $contentBase64, string $contentType = 'application/pdf'): array
    {
        return [
            'filename' => $filename,
            'content' => $contentBase64,
            'content_type' => $contentType,
        ];
    }
}
