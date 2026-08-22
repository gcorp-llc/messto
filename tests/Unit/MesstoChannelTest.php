<?php

namespace Gcorpllc\Messto\Tests\Unit;

use Gcorpllc\Messto\Channels\MesstoChannel;
use Gcorpllc\Messto\Facades\Messto;
use Gcorpllc\Messto\Gateways\SMSir;
use Gcorpllc\Messto\Tests\TestCase;
use Illuminate\Notifications\Notification;

class MesstoChannelTest extends TestCase
{
    public function test_notification_channel_sends_sms()
    {
        Messto::fake();

        $user = new class {
            public string $mobile = '09121112233';
        };

        $notification = new class extends Notification {
            public function toMessto($notifiable)
            {
                return 'Notification test message';
            }
        };

        $channel = new MesstoChannel();
        $channel->send($user, $notification);

        Messto::assertSentTo('09121112233', function ($item) {
            return $item['message'] === 'Notification test message';
        });
    }

    public function test_smsir_gateway_instantiation()
    {
        $gateway = new SMSir([
            'api_key' => 'test-key',
            'from' => '30001234',
        ]);

        $this->assertInstanceOf(SMSir::class, $gateway);
    }
}
