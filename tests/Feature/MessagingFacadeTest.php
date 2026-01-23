<?php

namespace Infoesportes\Messaging\Laravel\Tests\Feature;

use Infoesportes\Messaging\Laravel\Facades\Messaging;
use Infoesportes\Messaging\Laravel\Tests\TestCase;

class MessagingFacadeTest extends TestCase
{
    /** @test */
    public function facade_resolves_correctly(): void
    {
        $this->assertInstanceOf(
            \Infoesportes\Messaging\Laravel\Messaging::class,
            Messaging::getFacadeRoot()
        );
    }

    /** @test */
    public function config_is_published(): void
    {
        $this->assertNotNull(config('messaging.rabbitmq'));
        $this->assertNotNull(config('messaging.exchange'));
        $this->assertNotNull(config('messaging.queues'));
    }

    /** @test */
    public function routing_keys_are_configured(): void
    {
        $emailKeys = config('messaging.routing_keys.email');
        $this->assertArrayHasKey('transactional', $emailKeys);
        $this->assertEquals('email.transactional', $emailKeys['transactional']);

        $smsKeys = config('messaging.routing_keys.sms');
        $this->assertArrayHasKey('otp', $smsKeys);
        $this->assertEquals('sms.otp', $smsKeys['otp']);

        $whatsappKeys = config('messaging.routing_keys.whatsapp');
        $this->assertArrayHasKey('notification', $whatsappKeys);
        $this->assertEquals('whatsapp.notification', $whatsappKeys['notification']);
    }
}
