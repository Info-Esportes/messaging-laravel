<?php

return [
    /*
    |--------------------------------------------------------------------------
    | RabbitMQ Connection
    |--------------------------------------------------------------------------
    */
    'rabbitmq' => [
        'host' => env('RABBITMQ_HOST', 'localhost'),
        'port' => env('RABBITMQ_PORT', 5672),
        'user' => env('RABBITMQ_USER', 'guest'),
        'password' => env('RABBITMQ_PASSWORD', 'guest'),
        'vhost' => env('RABBITMQ_VHOST', '/'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Exchange Configuration
    |--------------------------------------------------------------------------
    */
    'exchange' => [
        'name' => env('RABBITMQ_EXCHANGE', 'messages.topic'),
        'type' => 'topic',
        'passive' => false,
        'durable' => env('RABBITMQ_EXCHANGE_DURABLE', true),
        'auto_delete' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    */
    'queues' => [
        'email' => [
            'name' => 'messages.email',
            'routing_keys' => ['email.*'],
            'durable' => true,
            'arguments' => [
                'x-queue-type' => ['S', 'quorum'],
            ],
        ],
        'sms' => [
            'name' => 'messages.sms',
            'routing_keys' => ['sms.*'],
            'durable' => true,
            'arguments' => [
                'x-queue-type' => ['S', 'quorum'],
            ],
        ],
        'whatsapp' => [
            'name' => 'messages.whatsapp',
            'routing_keys' => ['whatsapp.*'],
            'durable' => true,
            'arguments' => [
                'x-queue-type' => ['S', 'quorum'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Consumer Configuration
    |--------------------------------------------------------------------------
    */
    'consumer' => [
        'prefetch_count' => env('RABBITMQ_PREFETCH_COUNT', 10),
        'consumer_tag' => env('RABBITMQ_CONSUMER_TAG', 'laravel_consumer'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Routing Keys
    |--------------------------------------------------------------------------
    */
    'routing_keys' => [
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
    ],

    /*
    |--------------------------------------------------------------------------
    | Job Mapping
    |--------------------------------------------------------------------------
    | Map routing key prefixes to Laravel job classes
    */
    'job_mapping' => [
        'email' => "", // \Infoesportes\Messaging\Laravel\Jobs\ProcessEmailJob::class,
        'sms' => "", //\Infoesportes\Messaging\Laravel\Jobs\ProcessSMSJob::class,
        'whatsapp' => "" // \Infoesportes\Messaging\Laravel\Jobs\ProcessWhatsAppJob::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Laravel Queue Connection
    |--------------------------------------------------------------------------
    | The connection to use for dispatching jobs from RabbitMQ consumer
    */
    'queue_connection' => env('MESSAGING_QUEUE_CONNECTION', 'redis'),

    /*
    |--------------------------------------------------------------------------
    | Queue Name for Jobs
    |--------------------------------------------------------------------------
    */
    'queue_name' => env('MESSAGING_QUEUE_NAME', 'messaging'),
];
