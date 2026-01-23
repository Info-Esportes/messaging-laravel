<?php

namespace Infoesportes\Messaging\Laravel\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Infoesportes\Messaging\Laravel\MessagingServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * Get package providers.
     */
    protected function getPackageProviders($app): array
    {
        return [
            MessagingServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     */
    protected function getEnvironmentSetUp($app): void
    {
        // Setup default config
        $app['config']->set('messaging.rabbitmq', [
            'host' => 'localhost',
            'port' => 5672,
            'user' => 'guest',
            'password' => 'guest',
            'vhost' => '/',
        ]);

        $app['config']->set('messaging.exchange', [
            'name' => 'messages.topic',
            'type' => 'topic',
            'durable' => true,
        ]);

        $app['config']->set('messaging.queues', [
            'email' => [
                'name' => 'messages.email',
                'routing_keys' => ['email.*'],
                'durable' => true,
            ],
            'sms' => [
                'name' => 'messages.sms',
                'routing_keys' => ['sms.*'],
                'durable' => true,
            ],
            'whatsapp' => [
                'name' => 'messages.whatsapp',
                'routing_keys' => ['whatsapp.*'],
                'durable' => true,
            ],
        ]);

        $app['config']->set('messaging.routing_keys', [
            'email' => [
                'transactional' => 'email.transactional',
                'marketing' => 'email.marketing',
            ],
            'sms' => [
                'otp' => 'sms.otp',
                'alert' => 'sms.alert',
            ],
            'whatsapp' => [
                'notification' => 'whatsapp.notification',
                'support' => 'whatsapp.support',
            ],
        ]);

        $app['config']->set('messaging.job_mapping', [
            'email' => \Infoesportes\Messaging\Laravel\Jobs\ProcessEmailJob::class,
            'sms' => \Infoesportes\Messaging\Laravel\Jobs\ProcessSMSJob::class,
            'whatsapp' => \Infoesportes\Messaging\Laravel\Jobs\ProcessWhatsAppJob::class,
        ]);
    }
}
