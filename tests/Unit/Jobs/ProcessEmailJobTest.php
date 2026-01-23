<?php

namespace Infoesportes\Messaging\Laravel\Tests\Unit\Jobs;

use Illuminate\Support\Facades\Log;
use Infoesportes\Messaging\Laravel\Jobs\ProcessEmailJob;
use Infoesportes\Messaging\Laravel\Tests\TestCase;

class ProcessEmailJobTest extends TestCase
{
    /** @test */
    public function it_can_be_instantiated(): void
    {
        $job = new ProcessEmailJob(
            data: ['to' => 'test@example.com', 'subject' => 'Test'],
            routingKey: 'email.transactional'
        );

        $this->assertInstanceOf(ProcessEmailJob::class, $job);
        $this->assertEquals(['to' => 'test@example.com', 'subject' => 'Test'], $job->data);
        $this->assertEquals('email.transactional', $job->routingKey);
    }

    /** @test */
    public function it_logs_when_processing(): void
    {
        Log::shouldReceive('info')
            ->twice()
            ->withArgs(function ($message, $context) {
                return str_contains($message, 'email message');
            });

        $job = new ProcessEmailJob(
            data: ['to' => 'test@example.com'],
            routingKey: 'email.transactional'
        );

        $job->handle();
    }

    /** @test */
    public function it_logs_on_failure(): void
    {
        Log::shouldReceive('error')
            ->once()
            ->withArgs(function ($message, $context) {
                return str_contains($message, 'Failed to process email message');
            });

        $job = new ProcessEmailJob(
            data: ['to' => 'test@example.com'],
            routingKey: 'email.transactional'
        );

        $exception = new \Exception('Test error');
        $job->failed($exception);
    }
}
