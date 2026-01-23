<?php

namespace Infoesportes\Messaging\Laravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessSMSJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 30;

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
        Log::info('Processing SMS message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
        ]);

        // TODO: Implement your SMS sending logic here
        // Example:
        // $smsProvider = app(SMSProviderInterface::class);
        // $smsProvider->send($this->data['to'], $this->data['message']);

        Log::info('SMS message processed successfully', [
            'routing_key' => $this->routingKey,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to process SMS message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
            'error' => $exception->getMessage(),
        ]);
    }
}
