<?php

namespace Gcorpllc\Messto;

use Gcorpllc\Messto\Models\MesstoMessage;
use Illuminate\Support\Facades\Facade;

class Messto
{
    protected GatewayManager $manager;
    protected ?string $recipient = null;
    protected ?string $message = null;
    protected ?string $pattern = null;
    protected array $params = [];
    protected ?string $driver = null;
    protected bool $isOtp = false;

    public function __construct(GatewayManager $manager)
    {
        $this->manager = $manager;
    }

    public static function to(string $recipient): self
    {
        $instance = app(self::class);
        $instance->recipient = $recipient;
        return $instance;
    }

    public function message(string $message): self
    {
        $this->message = $message;
        return $this;
    }

    public function pattern(string $pattern): self
    {
        $this->pattern = $pattern;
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
        $this->message = $code; // fallback
        return $this;
    }

    public function driver(string $driver): self
    {
        $this->driver = $driver;
        return $this;
    }

    public function send(): array
    {
        $drivers = $this->driver ? [$this->driver] : $this->manager->getActiveDrivers();
        $lastResult = ['success' => false, 'error' => 'No active drivers found.'];

        foreach ($drivers as $driverName) {
            try {
                $gateway = $this->manager->driver($driverName);

                if ($this->isOtp) {
                    $result = $gateway->sendOtp($this->recipient, $this->params['code']);
                } elseif ($this->pattern) {
                    $result = $gateway->sendPattern($this->recipient, $this->pattern, $this->params);
                } else {
                    $result = $gateway->send($this->recipient, $this->message);
                }

                $this->logMessage($driverName, $result);

                if ($result['success']) {
                    return $result;
                }

                $lastResult = $result;
            } catch (\Exception $e) {
                $lastResult = ['success' => false, 'error' => $e->getMessage()];
                $this->logMessage($driverName, $lastResult);
            }
        }

        return $lastResult;
    }

    protected function logMessage(string $driver, array $result): void
    {
        MesstoMessage::create([
            'recipient' => $this->recipient,
            'content' => $this->pattern ? "Pattern: {$this->pattern} | Params: " . json_encode($this->params) : $this->message,
            'driver' => $driver,
            'status' => $result['success'] ? 'sent' : 'failed',
            'tracking_code' => $result['tracking_code'] ?? null,
            'response' => $result['response'] ?? ['error' => $result['error'] ?? 'Unknown'],
            'sent_at' => $result['success'] ? now() : null,
        ]);
    }
}
