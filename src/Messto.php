<?php

namespace Gcorpllc\Messto;

use Gcorpllc\Messto\Events\ProviderFailedOver;
use Gcorpllc\Messto\Events\SmsFailed;
use Gcorpllc\Messto\Events\SmsSending;
use Gcorpllc\Messto\Events\SmsSent;
use Gcorpllc\Messto\Jobs\SendSmsJob;
use Gcorpllc\Messto\Models\MesstoMessage;
use Gcorpllc\Messto\Testing\MesstoFake;

class Messto
{
    protected GatewayManager $manager;
    protected string|array|null $recipient = null;
    protected ?string $message = null;
    protected ?string $pattern = null;
    protected array $params = [];
    protected ?string $driver = null;
    protected bool $isOtp = false;

    public function __construct(GatewayManager $manager)
    {
        $this->manager = $manager;
    }

    public static function fake(): MesstoFake
    {
        $fake = new MesstoFake();
        app()->instance('messto', $fake);
        \Gcorpllc\Messto\Facades\Messto::swap($fake);
        return $fake;
    }

    public static function extend(string $driver, \Closure $callback): void
    {
        app(GatewayManager::class)->extend($driver, $callback);
    }

    public static function __callStatic(string $method, array $parameters)
    {
        $instance = new static(app(GatewayManager::class));
        return $instance->$method(...$parameters);
    }

    public function to(string|array $recipient): self
    {
        $this->recipient = $recipient;
        return $this;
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

    public function sendAsync(): void
    {
        SendSmsJob::dispatch(
            $this->recipient,
            $this->message,
            $this->pattern,
            $this->params,
            $this->driver,
            $this->isOtp
        );
    }

    public function bulkSend(): array
    {
        $recipients = is_array($this->recipient) ? $this->recipient : [$this->recipient];
        $results = [];

        foreach ($recipients as $to) {
            $pending = new static($this->manager);
            $pending->recipient = $to;
            $pending->message = $this->message;
            $pending->pattern = $this->pattern;
            $pending->params = $this->params;
            $pending->driver = $this->driver;
            $pending->isOtp = $this->isOtp;

            $results[$to] = $pending->send();
        }

        return $results;
    }

    public function send(): array
    {
        if (is_array($this->recipient)) {
            return $this->bulkSend();
        }

        SmsSending::dispatch(
            $this->recipient,
            $this->message,
            $this->pattern,
            $this->params,
            $this->driver
        );

        $drivers = $this->driver ? [$this->driver] : $this->manager->getActiveDrivers();
        $lastResult = ['success' => false, 'error' => 'No active drivers found.'];
        $previousDriver = null;

        foreach ($drivers as $driverName) {
            if ($previousDriver !== null) {
                ProviderFailedOver::dispatch(
                    $this->recipient,
                    $previousDriver,
                    $driverName,
                    $lastResult['error'] ?? 'Primary driver failed.'
                );
            }

            try {
                $gateway = $this->manager->driver($driverName);

                if ($this->isOtp) {
                    $result = $gateway->sendOtp($this->recipient, $this->params['code'] ?? '');
                } elseif ($this->pattern) {
                    $result = $gateway->sendPattern($this->recipient, $this->pattern, $this->params);
                } else {
                    $result = $gateway->send($this->recipient, $this->message ?? '');
                }

                $this->logMessage($driverName, $result);

                if ($result['success']) {
                    SmsSent::dispatch(
                        $this->recipient,
                        $driverName,
                        $result,
                        $this->message,
                        $this->pattern
                    );
                    return $result;
                }

                $lastResult = $result;
                $previousDriver = $driverName;
            } catch (\Exception $e) {
                $lastResult = ['success' => false, 'error' => $e->getMessage()];
                $this->logMessage($driverName, $lastResult);
                $previousDriver = $driverName;
            }
        }

        SmsFailed::dispatch(
            $this->recipient,
            $previousDriver ?? $this->driver,
            $lastResult,
            $this->message
        );

        return $lastResult;
    }

    protected function logMessage(string $driver, array $result): void
    {
        try {
            MesstoMessage::create([
                'recipient' => $this->recipient,
                'content' => $this->pattern ? "Pattern: {$this->pattern} | Params: " . json_encode($this->params) : $this->message,
                'pattern_id' => $this->pattern,
                'driver' => $driver,
                'provider_used' => $driver,
                'status' => $result['success'] ? 'sent' : 'failed',
                'tracking_code' => $result['tracking_code'] ?? null,
                'cost' => $result['cost'] ?? null,
                'retry_count' => 0,
                'response' => $result['response'] ?? ['error' => $result['error'] ?? 'Unknown'],
                'metadata' => [
                    'params' => $this->params,
                    'is_otp' => $this->isOtp,
                ],
                'sent_at' => $result['success'] ? now() : null,
            ]);
        } catch (\Throwable $e) {
            // Log table might not exist in tests or non-db environments
        }
    }
}
