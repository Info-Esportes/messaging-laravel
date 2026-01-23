<?php

namespace Infoesportes\Messaging\Laravel;

use Illuminate\Support\ServiceProvider;
use Infoesportes\Messaging\Laravel\Commands\ConsumeMessagesCommand;

class MessagingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/messaging.php',
            'messaging'
        );

        $this->app->singleton('messaging', function ($app) {
            return new Messaging();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/config/messaging.php' => config_path('messaging.php'),
            ], 'messaging-config');

            $this->commands([
                ConsumeMessagesCommand::class,
            ]);
        }
    }
}
