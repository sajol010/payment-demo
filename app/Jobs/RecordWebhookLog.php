<?php

namespace App\Jobs;

use App\Models\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecordWebhookLog implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $gateway,
        public readonly ?string $eventType,
        public readonly string $payload
    ) {
    }

    public function handle(): void
    {
        WebhookLog::create([
            'gateway' => $this->gateway,
            'event_type' => $this->eventType,
            'payload' => $this->payload,
            'received_at' => now(),
        ]);
    }
}
