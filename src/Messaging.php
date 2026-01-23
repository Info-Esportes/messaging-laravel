<?php

namespace Infoesportes\Messaging\Laravel;

use InfoEsportes\Messaging\DTO\EmailMessage;
use InfoEsportes\Messaging\DTO\SMSMessage;
use InfoEsportes\Messaging\DTO\WhatsAppMessage;
use InfoEsportes\Messaging\Core\MessageFactory;
use InfoEsportes\Messaging\Core\MessagePriority;
use InfoEsportes\Messaging\Core\MessageType;
use InfoEsportes\Messaging\Publisher\PublisherConfig;
use InfoEsportes\Messaging\Publisher\RabbitMQPublisher;

class Messaging
{
    protected ?RabbitMQPublisher $publisher = null;

    protected ?PublisherConfig $config = null;

    /**
     * Get or create the publisher instance.
     */
    protected function getPublisher(): RabbitMQPublisher
    {
        if ($this->publisher === null) {
            $this->config = new PublisherConfig(
                [
                    "host" => config('messaging.rabbitmq.host'),
                    "port" => config('messaging.rabbitmq.port'),
                    "user" => config('messaging.rabbitmq.user'),
                    "password" => config('messaging.rabbitmq.password'),
                    "vhost" => config('messaging.rabbitmq.vhost'),
                    "exchangeName" => config('messaging.exchange.name'),
                    "exchangeType" => config('messaging.exchange.type'),
                    "durable" => config('messaging.exchange.durable', true)
                ]
            );

            $this->publisher = new RabbitMQPublisher($this->config->toArray());
        }

        return $this->publisher;
    }

    /**
     * Publish a message to RabbitMQ.
     * @param 'email'|'sms'|'whatsapp' $type
     * @param string $routingKey
     * @param array $data
     * @param array $options
     * 
     */
    public function publish(string $type, string $routingKey, array $data, array $options = []): void
    {
        $message = MessageFactory::make($type, array_merge([
            'routing_key' => $routingKey,
            'priority' => $options['priority'] ?? MessagePriority::NORMAL,
            'headers' => $options['headers'] ?? [],
        ], $data), $options['source'] ?? 'laravel_app');

        $this
            ->getPublisher()
            ->publish(
                $this->config->getExchange(),
                $routingKey,
                $message->toArray(),
                $message->getPriority()
            );
    }

    /**
     * Publish an email message.
     */
    public function publishEmail(string $type, EmailMessage  $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.email');
        $routingKey = $routingKeys[$type] ?? "email.{$type}";

        $this->publish(MessageType::EMAIL, $routingKey, $data->toArray(), $options);
    }

    /**
     * Publish an SMS message.
     */
    public function publishSms(string $type, SMSMessage $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.sms');
        $routingKey = $routingKeys[$type] ?? "sms.{$type}";

        $this->publish(MessageType::SMS, $routingKey, $data->toArray(), $options);
    }

    /**
     * Publish a WhatsApp message.
     */
    public function publishWhatsApp(string $type, WhatsAppMessage $data, array $options = []): void
    {
        $routingKeys = config('messaging.routing_keys.whatsapp');
        $routingKey = $routingKeys[$type] ?? "whatsapp.{$type}";

        $this->publish(MessageType::WHATSAPP, $routingKey, $data->toArray(), $options);
    }

    /**
     * Close the publisher connection.
     */
    public function close(): void
    {
        if ($this->publisher !== null) {
            $this->publisher->disconnect();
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
