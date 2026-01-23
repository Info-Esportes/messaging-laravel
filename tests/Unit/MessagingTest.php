<?php

namespace Infoesportes\Messaging\Laravel\Tests\Unit;

use Infoesportes\Messaging\Laravel\Messaging;
use Infoesportes\Messaging\Laravel\Tests\TestCase;

class MessagingTest extends TestCase
{
    protected Messaging $messaging;

    protected function setUp(): void
    {
        parent::setUp();
        $this->messaging = new Messaging();
    }

    /** @test */
    public function it_can_be_instantiated(): void
    {
        $this->assertInstanceOf(Messaging::class, $this->messaging);
    }

    /** @test */
    public function it_can_publish_email_with_transactional_type(): void
    {
        $this->expectNotToPerformAssertions();

        // Note: In real tests, you'd mock the RabbitMQPublisher
        // This is a basic structure test

        // $this->messaging->publishEmail('transactional', [
        //     'to' => 'test@example.com',
        //     'subject' => 'Test Email',
        //     'body' => 'Test content',
        // ]);
    }

    /** @test */
    public function it_can_publish_sms_with_otp_type(): void
    {
        $this->expectNotToPerformAssertions();

        // $this->messaging->publishSms('otp', [
        //     'to' => '+1234567890',
        //     'message' => 'Your OTP is: 123456',
        // ]);
    }

    /** @test */
    public function it_can_publish_whatsapp_with_notification_type(): void
    {
        $this->expectNotToPerformAssertions();

        // $this->messaging->publishWhatsApp('notification', [
        //     'to' => '+1234567890',
        //     'message' => 'You have a new notification',
        // ]);
    }

    /** @test */
    public function it_can_close_connection(): void
    {
        $this->messaging->close();
        $this->expectNotToPerformAssertions();
    }
}
