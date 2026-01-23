<?php

namespace Infoesportes\Messaging\Laravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessWhatsAppJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 45;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $data,
        public string $routingKey
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Processing WhatsApp message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
        ]);

        // TODO: Implement your WhatsApp sending logic here
        // Example:
        // $whatsappProvider = app(WhatsAppProviderInterface::class);
        // $whatsappProvider->send($this->data['to'], $this->data['message']);

        Log::info('WhatsApp message processed successfully', [
            'routing_key' => $this->routingKey,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to process WhatsApp message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
            'error' => $exception->getMessage(),
        ]);
    }
}
