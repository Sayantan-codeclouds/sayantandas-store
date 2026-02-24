<?php

namespace App\Services;

use App\Jobs\SendWithResend;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class MailerService
{
    protected function getFromString(): string
    {
        $email = config('services.resend.from.email') ?? env('MAIL_FROM_ADDRESS') ?? 'no-reply@example.com';
        $name  = config('services.resend.from.name') ?? env('MAIL_FROM_NAME', '');

        return $name ? sprintf('%s <%s>', $name, $email) : $email;
    }

    /**
     * Get the support email from config or env (fallback)
     */
    protected function getSupportEmail(): string
    {
        // Prefer config/mail support block, then services.contact, then env
        return config('mail.support.address')
            ?? config('services.contact.support_email')
            ?? env('SUPPORT_EMAIL')
            ?? env('MAIL_FROM_ADDRESS')
            ?? 'no-reply@example.com';
    }

    /**
     * Normalize "to" into the shape Resend expects:
     * - if string -> send as string
     * - if array of strings -> send as array of strings
     */
    protected function normalizeTo(mixed $to)
    {
        // If single string email given, return the string
        if (is_string($to)) {
            return $to;
        }

        // If array of objects like [['email'=>'x@x']] convert to ['x@x']
        if (is_array($to)) {
            $flat = [];
            foreach ($to as $item) {
                if (is_string($item)) {
                    $flat[] = $item;
                } elseif (is_array($item) && isset($item['email'])) {
                    $flat[] = $item['email'];
                } elseif (is_object($item) && isset($item->email)) {
                    $flat[] = $item->email;
                }
            }
            // if single recipient after flattening, return string
            if (count($flat) === 1) return $flat[0];
            return array_values($flat);
        }

        // fallback: try to string cast
        return (string) $to;
    }

    /**
     * Dispatch to queue (existing behavior).
     *
     * If $to is null/empty, default to SUPPORT email.
     */
    public function sendView(string|array|null $to, string $view, array $data, string $subject, array $attachments = [])
    {
        // Use support email when $to not provided
        if (empty($to)) {
            $to = $this->getSupportEmail();
        }

        $html = View::make($view, $data)->render();

        $toField = $this->normalizeTo($to);

        $payload = [
            'from' => $this->getFromString(),
            'to' => $toField,
            'subject' => $subject,
            'html' => $html,
        ];

        if (! empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        // dispatch job to send with Resend (async)
        SendWithResend::dispatch($payload);
    }

    /**
     * Synchronously send via Resend (use for debugging/testing).
     * If $to is null/empty, default to SUPPORT email.
     * Returns the decoded API response array on success.
     * Throws exception on failure.
     */
    public function sendNow(string|array|null $to, string $view, array $data, string $subject, array $attachments = []): array
    {
        if (empty($to)) {
            $to = $this->getSupportEmail();
        }

        $html = View::make($view, $data)->render();

        $toField = $this->normalizeTo($to);

        $payload = [
            'from' => $this->getFromString(),
            'to' => $toField,
            'subject' => $subject,
            'html' => $html,
        ];

        if (! empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        // Call ResendService directly (synchronous)
        $resend = app(\App\Services\ResendService::class);

        $result = $resend->send($payload);

        // Log result
        Log::info('MailerService sendNow result: ' . json_encode($result));

        return $result;
    }
}
