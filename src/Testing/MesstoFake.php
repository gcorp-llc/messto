<?php

namespace Gcorpllc\Messto\Testing;

use PHPUnit\Framework\Assert as PHPUnit;

class MesstoFake
{
    protected array $sent = [];
    protected string|array|null $recipient = null;
    protected ?string $message = null;
    protected ?string $pattern = null;
    protected array $params = [];
    protected ?string $driver = null;
    protected bool $isOtp = false;

    public function to(string|array $recipient): self
    {
        $instance = new static();
        $instance->sent = &$this->sent;
        $instance->recipient = $recipient;
        $instance->driver = $this->driver;
        return $instance;
    }

    public function message(string $message): self
    {
        $this->message = $message;
        return $this;
    }

    public function pattern(string $pattern, array $params = []): self
    {
        $this->pattern = $pattern;
        if (!empty($params)) {
            $this->params = $params;
        }
        return $this;
    }

    public function params(array $params): self
    {
        $this->params = $params;
        return $this;
    }

    public function otp(string $code): self
    {
        $this->isOtp = true;
        $this->params = ['code' => $code];
        $this->message = $code;
        return $this;
    }

    public function driver(string $driver): self
    {
        $this->driver = $driver;
        return $this;
    }

    public function send(): array
    {
        $recipients = is_array($this->recipient) ? $this->recipient : [$this->recipient];
        $trackingCodes = [];

        foreach ($recipients as $to) {
            $record = [
                'recipient' => $to,
                'message' => $this->message,
                'pattern' => $this->pattern,
                'params' => $this->params,
                'driver' => $this->driver ?? 'fake',
                'is_otp' => $this->isOtp,
            ];
            $this->sent[] = $record;
            $trackingCodes[] = 'fake-track-' . uniqid();
        }

        return [
            'success' => true,
            'tracking_code' => count($trackingCodes) === 1 ? $trackingCodes[0] : $trackingCodes,
            'response' => ['fake' => true],
        ];
    }

    public function bulkSend(): array
    {
        return $this->send();
    }

    public function sendAsync(): void
    {
        $this->send();
    }

    public function assertSentTo(string $recipient, $callback = null): void
    {
        $sentToRecipient = array_filter($this->sent, fn ($item) => $item['recipient'] === $recipient);

        PHPUnit::assertTrue(
            count($sentToRecipient) > 0,
            "No SMS was sent to [{$recipient}]."
        );

        if (is_callable($callback)) {
            $passed = false;
            foreach ($sentToRecipient as $item) {
                if ($callback($item)) {
                    $passed = true;
                    break;
                }
            }
            PHPUnit::assertTrue($passed, "SMS sent to [{$recipient}] did not pass truth test.");
        }
    }

    public function assertSentPattern(string $recipient, string $pattern, array $params = []): void
    {
        $sent = array_filter($this->sent, function ($item) use ($recipient, $pattern, $params) {
            if ($item['recipient'] !== $recipient || $item['pattern'] !== $pattern) {
                return false;
            }
            if (!empty($params)) {
                foreach ($params as $key => $val) {
                    if (!isset($item['params'][$key]) || $item['params'][$key] != $val) {
                        return false;
                    }
                }
            }
            return true;
        });

        PHPUnit::assertTrue(
            count($sent) > 0,
            "No pattern SMS [{$pattern}] was sent to [{$recipient}]."
        );
    }

    public function assertNothingSent(): void
    {
        PHPUnit::assertEmpty($this->sent, "SMS messages were sent unexpectedly.");
    }

    public function sent(): array
    {
        return $this->sent;
    }
}
