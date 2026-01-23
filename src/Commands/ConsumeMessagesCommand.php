<?php

namespace Infoesportes\Messaging\Laravel\Commands;

use Illuminate\Console\Command;
use InfoEsportes\Messaging\Consumer\ConsumerConfig as ConsumerConsumerConfig;
use Infoesportes\Messaging\RabbitMQ\Consumer\ConsumerConfig;
use Infoesportes\Messaging\RabbitMQ\Consumer\RabbitMQConsumer;
use Infoesportes\Messaging\RabbitMQ\Core\Message;

class ConsumeMessagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'messaging:consume
                          {queue : The queue to consume from (email, sms, whatsapp)}
                          {--timeout=0 : Timeout in seconds (0 for infinite)}';

    /**
     * The console command description.
     */
    protected $description = 'Consume messages from RabbitMQ and dispatch Laravel jobs';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $queueType = $this->argument('queue');
        $timeout = (int) $this->option('timeout');

        $queueConfig = config("messaging.queues.{$queueType}");

        if (!$queueConfig) {
            $this->error("Invalid queue type: {$queueType}");
            return self::FAILURE;
        }

        $this->info("Starting consumer for queue: {$queueConfig['name']}");

        try {
            $consumerConfig = new ConsumerConsumerConfig(
                host: config('messaging.rabbitmq.host'),
                port: config('messaging.rabbitmq.port'),
                user: config('messaging.rabbitmq.user'),
                password: config('messaging.rabbitmq.password'),
                vhost: config('messaging.rabbitmq.vhost'),
                exchangeName: config('messaging.exchange.name'),
                exchangeType: config('messaging.exchange.type'),
                queueName: $queueConfig['name'],
                routingKeys: $queueConfig['routing_keys'],
                durable: $queueConfig['durable'] ?? true,
                queueArguments: $queueConfig['arguments'] ?? [],
                prefetchCount: config('messaging.consumer.prefetch_count'),
                consumerTag: config('messaging.consumer.consumer_tag')
            );

            $consumer = new RabbitMQConsumer($consumerConfig);

            $consumer->consume(function (Message $message) use ($queueType) {
                $this->processMessage($message, $queueType);
            }, $timeout);

            $this->info('Consumer stopped gracefully');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error consuming messages: {$e->getMessage()}");
            $this->error($e->getTraceAsString());
            return self::FAILURE;
        }
    }

    /**
     * Process incoming message and dispatch Laravel job.
     */
    protected function processMessage(Message $message, string $queueType): void
    {
        try {
            $data = json_decode($message->getBody(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error("Invalid JSON in message: " . json_last_error_msg());
                return;
            }

            $jobClass = config("messaging.job_mapping.{$queueType}");

            if (!$jobClass || !class_exists($jobClass)) {
                $this->error("Job class not found for queue type: {$queueType}");
                return;
            }

            $this->line("Processing message from routing key: {$message->getRoutingKey()}");

            // Dispatch Laravel job to Redis/Database queue (monitored by Horizon)
            dispatch(new $jobClass($data, $message->getRoutingKey()))
                ->onConnection(config('messaging.queue_connection'))
                ->onQueue(config('messaging.queue_name'));

            $this->info("✓ Job dispatched successfully");
        } catch (\Exception $e) {
            $this->error("Error processing message: {$e->getMessage()}");
            throw $e; // Re-throw to let consumer handle retry logic
        }
    }
}
