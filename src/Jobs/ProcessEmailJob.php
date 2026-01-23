<?php

namespace Infoesportes\Messaging\Laravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 60;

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
        Log::info('Processing email message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
        ]);

        // TODO: Implement your email sending logic here
        // Example:
        // Mail::to($this->data['to'])
        //     ->send(new YourMailableClass($this->data));

        Log::info('Email message processed successfully', [
            'routing_key' => $this->routingKey,
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to process email message', [
            'routing_key' => $this->routingKey,
            'data' => $this->data,
            'error' => $exception->getMessage(),
        ]);
    }
}
