<?php

namespace Infoesportes\Messaging\Laravel;

use Infoesportes\Messaging\RabbitMQ\Core\Message;
use Infoesportes\Messaging\RabbitMQ\Core\MessageFactory;
use Infoesportes\Messaging\RabbitMQ\Core\MessagePriority;
use Infoesportes\Messaging\RabbitMQ\Publisher\PublisherConfig;
use Infoesportes\Messaging\RabbitMQ\Publisher\RabbitMQPublisher;

class Messaging
{
    protected ?RabbitMQPublisher $publisher = null;

    /**
     * Get or create the publisher instance.
     */
    protected function getPublisher(): RabbitMQPublisher
    {
        if ($this->publisher === null) {
            $config = new PublisherConfig(
                host: config('messaging.rabbitmq.host'),
                port: config('messaging.rabbitmq.port'),
                user: config('messaging.rabbitmq.user'),
                password: config('messaging.rabbitmq.password'),
                vhost: config('messaging.rabbitmq.vhost'),
                exchangeName: config('messaging.exchange.name'),
                exchangeType: config('messaging.exchange.type'),
                durable: config('messaging.exchange.durable', true)
            );

            $this->publisher = new RabbitMQPublisher($config);
        }

        return $this->publisher;
    }

    /**
     * Publish a message to RabbitMQ.
     */
    public function publish(string $routingKey, array $data, array $options = []): void
    {
        $message = MessageFactory::createFromArray([
            'routing_key' => $routingKey,
            'data' => $data,
            'priority' => $options['priority'] ?? MessagePriority::NORMAL->value,
            'headers' => $options['headers'] ?? [],
        ]);

        $this->getPublisher()->publish($message);
    }

    /**
     * Publish an email message.
     */
    public function publishEmail(string $type, array $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.email');
        $routingKey = $routingKeys[$type] ?? "email.{$type}";

        $this->publish($routingKey, $data, $options);
    }

    /**
     * Publish an SMS message.
     */
    public function publishSms(string $type, array $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.sms');
        $routingKey = $routingKeys[$type] ?? "sms.{$type}";

        $this->publish($routingKey, $data, $options);
    }

    /**
     * Publish a WhatsApp message.
     */
    public function publishWhatsApp(string $type, array $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.whatsapp');
        $routingKey = $routingKeys[$type] ?? "whatsapp.{$type}";

        $this->publish($routingKey, $data, $options);
    }

    /**
     * Close the publisher connection.
     */
    public function close(): void
    {
        if ($this->publisher !== null) {
            $this->publisher->close();
            $this->publisher = null;
        }
    }

    /**
     * Clean up on destruction.
     */
    public function __destruct()
    {
        $this->close();
    }
}
