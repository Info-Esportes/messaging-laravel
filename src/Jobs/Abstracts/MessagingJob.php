<?php

declare(strict_types=1);

namespace Infoesportes\Messaging\Laravel\Jobs\Abstracts;

use Illuminate\Support\Facades\Log;
use Infoesportes\Messaging\Laravel\Constants\JobDispatchType;

abstract class MessagingJob
{

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Processing message', [
            'class' => static::class,
        ]);

        $this->publish();

        Log::info('message processed successfully', [
            'class' => static::class,
        ]);
    }


    public function publish(): void
    {
        throw new \Exception('Publish method not implemented.');
    }


    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {

        Log::error('Failed to process message', [
            'class' => static::class,
            'error' => $exception->getMessage(),
            ...get_object_vars($this),
        ]);
    }
}
