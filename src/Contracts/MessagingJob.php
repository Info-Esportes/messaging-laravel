<?php

declare(strict_types=1);

namespace Infoesportes\Messaging\Laravel\Contracts;

interface MessagingJob
{
    /**
     * Execute the job.
     */
    public function handle(): void;

    public function publish(): void;

    public function consume(): void;

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void;
}
