<?php

namespace Gcorpllc\Messto\Tests\Feature;

use Gcorpllc\Messto\Events\ProviderFailedOver;
use Gcorpllc\Messto\Events\SmsFailed;
use Gcorpllc\Messto\Events\SmsSending;
use Gcorpllc\Messto\Events\SmsSent;
use Gcorpllc\Messto\Facades\Messto;
use Gcorpllc\Messto\Jobs\SendSmsJob;
use Gcorpllc\Messto\Models\MesstoMessage;
use Gcorpllc\Messto\Tests\TestCase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;

class MesstoFeatureTest extends TestCase
{
    public function test_standard_sms_sending()
    {
        Event::fake([SmsSending::class, SmsSent::class]);

        $result = Messto::to('09123456789')->message('Test message')->send();

        $this->assertTrue($result['success']);
        Event::assertDispatched(SmsSending::class);
        Event::assertDispatched(SmsSent::class);

        $this->assertDatabaseHas('messto_messages', [
            'recipient' => '09123456789',
            'content' => 'Test message',
            'driver' => 'log',
            'status' => 'sent',
        ]);
    }

    public function test_runtime_driver_switching()
    {
        $result = Messto::driver('log')->to('09123456789')->message('Driver switch test')->send();

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('messto_messages', [
            'recipient' => '09123456789',
            'driver' => 'log',
        ]);
    }

    public function test_pattern_sms_sending()
    {
        $result = Messto::to('09123456789')
            ->pattern('welcome-code', ['code' => '1234'])
            ->send();

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('messto_messages', [
            'recipient' => '09123456789',
            'pattern_id' => 'welcome-code',
            'status' => 'sent',
        ]);
    }

    public function test_otp_sending()
    {
        $result = Messto::to('09123456789')->otp('5555')->send();

        $this->assertTrue($result['success']);
    }

    public function test_bulk_sms_sending()
    {
        $recipients = ['09121111111', '09122222222'];
        $results = Messto::to($recipients)->message('Bulk alert')->bulkSend();

        $this->assertCount(2, $results);
        $this->assertTrue($results['09121111111']['success']);
        $this->assertTrue($results['09122222222']['success']);

        $this->assertDatabaseHas('messto_messages', ['recipient' => '09121111111']);
        $this->assertDatabaseHas('messto_messages', ['recipient' => '09122222222']);
    }

    public function test_async_sms_sending()
    {
        Queue::fake();

        Messto::to('09123456789')->message('Queued Alert')->sendAsync();

        Queue::assertPushed(SendSmsJob::class, function ($job) {
            return $job->recipient === '09123456789' && $job->message === 'Queued Alert';
        });
    }

    public function test_driver_failover_mechanism()
    {
        Event::fake([ProviderFailedOver::class, SmsSent::class]);

        config(['messto.failover_chain' => ['failing_driver', 'log']]);

        Messto::extend('failing_driver', function () {
            return new class implements \Gcorpllc\Messto\Contracts\GatewayInterface {
                public function send(string $to, string $message): array {
                    return ['success' => false, 'error' => 'Simulated Failure'];
                }
                public function sendPattern(string $to, string $pattern, array $params): array {
                    return ['success' => false, 'error' => 'Simulated Failure'];
                }
                public function sendOtp(string $to, string $code): array {
                    return ['success' => false, 'error' => 'Simulated Failure'];
                }
                public function getBalance(): float|string { return 0; }
            };
        });

        $result = Messto::to('09123456789')->message('Failover test')->send();

        $this->assertTrue($result['success']);
        Event::assertDispatched(ProviderFailedOver::class, function ($event) {
            return $event->failedDriver === 'failing_driver' && $event->fallbackDriver === 'log';
        });
        Event::assertDispatched(SmsSent::class);
    }

    public function test_messto_fake_assertions()
    {
        Messto::fake();

        Messto::driver('custom_fake')->to('09123456789')->message('Fake test')->send();
        Messto::to('09129999999')->pattern('otp-pattern', ['code' => '9999'])->send();

        Messto::assertSentTo('09123456789', function ($item) {
            return $item['message'] === 'Fake test' && $item['driver'] === 'custom_fake';
        });

        Messto::assertSentPattern('09129999999', 'otp-pattern', ['code' => '9999']);
    }
}
