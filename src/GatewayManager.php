<?php

namespace Gcorpllc\Messto;

use Gcorpllc\Messto\Contracts\GatewayInterface;
use Gcorpllc\Messto\Models\MesstoGateway;
use Closure;

class GatewayManager
{
    protected array $drivers = [
        'melipayamak' => Gateways\MeliPayamak::class,
        'kavenegar' => Gateways\Kavenegar::class,
        'farazsms' => Gateways\FarazSMS::class,
        'ghasedak' => Gateways\Ghasedak::class,
        'smsir' => Gateways\SMSir::class,
        'twilio' => Gateways\Twilio::class,
        'vonage' => Gateways\Vonage::class,
        'log' => Gateways\LogDriver::class,
        'fake' => Gateways\LogDriver::class,
    ];

    protected array $customCreators = [];

    public function extend(string $driver, Closure $callback): self
    {
        $this->customCreators[$driver] = $callback;
        return $this;
    }

    public function driver(string $name = null, array $config = []): GatewayInterface
    {
        $name = $name ?: $this->getDefaultDriverName();

        if (isset($this->customCreators[$name])) {
            return call_user_func($this->customCreators[$name], $this->getDriverConfig($name));
        }

        if (!isset($this->drivers[$name])) {
            throw new \InvalidArgumentException("Driver [{$name}] not supported.");
        }

        $config = !empty($config) ? $config : $this->getDriverConfig($name);
        $class = $this->drivers[$name];

        return new $class($config);
    }

    public function getDefaultDriverName(): string
    {
        // 1. Check DB for default active gateway
        try {
            $dbDefault = MesstoGateway::where('is_active', true)->where('is_default', true)->first();
            if ($dbDefault) {
                return $dbDefault->driver;
            }
        } catch (\Throwable $e) {
            // Fallback if table doesn't exist yet
        }

        // 2. Check ENV/Config
        return config('messto.default_gateway', 'melipayamak');
    }

    public function getDriverConfig(string $name): array
    {
        // 1. Check DB
        try {
            $dbGateway = MesstoGateway::where('driver', $name)->where('is_active', true)->first();
            if ($dbGateway) {
                return $dbGateway->settings ?? [];
            }
        } catch (\Throwable $e) {
            // Fallback if table doesn't exist yet
        }

        // 2. Check Config (which includes ENV via env())
        return config("messto.gateways.{$name}", []);
    }

    public function getActiveDrivers(): array
    {
        // Check if failover chain is configured in config
        $failoverChain = config('messto.failover_chain', []);
        if (!empty($failoverChain)) {
            return $failoverChain;
        }

        try {
            $dbDrivers = MesstoGateway::where('is_active', true)->orderBy('is_default', 'desc')->get();

            if ($dbDrivers->isNotEmpty()) {
                return $dbDrivers->pluck('driver')->toArray();
            }
        } catch (\Throwable $e) {
            // Fallback if table doesn't exist yet
        }

        return [$this->getDefaultDriverName()];
    }
}
