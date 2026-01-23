<?php

declare(strict_types=1);

namespace Infoesportes\Messaging\Laravel\Jobs\Abstracts;

use Illuminate\Support\Facades\Log;
use Infoesportes\Messaging\Laravel\Constants\JobDispatchType;
use Infoesportes\Messaging\Laravel\Contracts\MessagingJob as ContractsMessagingJob;

abstract class MessagingJob implements ContractsMessagingJob
{

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Processing message', [
            'class' => static::class,
        ]);

        switch ($this->getJobType()) {
            case JobDispatchType::CONSUMER:
                $this->consume();
                break;
            case JobDispatchType::PUBLISHER:
                $this->publish();
                break;
            default:
                throw new \Exception('Invalid job type: ' . $this->getJobType());
        }

        Log::info('message processed successfully', [
            'class' => static::class,
        ]);
    }


    public function publish(): void
    {
        throw new \Exception('Publish method not implemented.');
    }

    public function consume(): void
    {
        throw new \Exception('Consume method not implemented.');
    }

    /**
     * @return "publisher"|"consumer" 
     */
    protected function getJobType(): string
    {
        throw new \Exception('getJobType method not implemented.');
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
