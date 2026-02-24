<?php

namespace App\Jobs;

use App\Services\ResendService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWithResend implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function handle(ResendService $resend)
    {
        try {
            $result = $resend->send($this->payload);
            // store or log result for debugging
            Log::info('SendWithResend success: ' . json_encode($result));
        } catch (\Throwable $e) {
            Log::error('SendWithResend failed: ' . $e->getMessage(), [
                'payload' => $this->payload,
                'exception' => $e
            ]);
            // Optionally re-throw or swallow depending on desired behavior
            throw $e;
        }
    }
}
