<?php

namespace Infoesportes\Messaging\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void publish(string $routingKey, array $data, array $options = [])
 * @method static void publishEmail(string $type, array $data, array $options = [])
 * @method static void publishSms(string $type, array $data, array $options = [])
 * @method static void publishWhatsApp(string $type, array $data, array $options = [])
 *
 * @see \Infoesportes\Messaging\Laravel\Messaging
 */
class Messaging extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'messaging';
    }
}
