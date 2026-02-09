<?php

namespace Gcorpllc\Messto;

use Gcorpllc\Messto\Contracts\GatewayInterface;
use Gcorpllc\Messto\Models\MesstoGateway;
use Illuminate\Support\Facades\Log;

class GatewayManager
{
    protected array $drivers = [
        'melipayamak' => Gateways\MeliPayamak::class,
        'kavenegar' => Gateways\Kavenegar::class,
        'farazsms' => Gateways\FarazSMS::class,
        'ghasedak' => Gateways\Ghasedak::class,
        'twilio' => Gateways\Twilio::class,
        'vonage' => Gateways\Vonage::class,
    ];

    public function driver(string $name = null, array $config = []): GatewayInterface
    {
        $name = $name ?: $this->getDefaultDriverName();

        if (!isset($this->drivers[$name])) {
            throw new \Exception("Driver [{$name}] not supported.");
        }

        $config = !empty($config) ? $config : $this->getDriverConfig($name);
        $class = $this->drivers[$name];

        return new $class($config);
    }

    protected function getDefaultDriverName(): string
    {
        // 1. Check DB for default active gateway
        $dbDefault = MesstoGateway::where('is_active', true)->where('is_default', true)->first();
        if ($dbDefault) {
            return $dbDefault->driver;
        }

        // 2. Check ENV/Config
        return config('messto.default_gateway', 'melipayamak');
    }

    protected function getDriverConfig(string $name): array
    {
        // 1. Check DB
        $dbGateway = MesstoGateway::where('driver', $name)->where('is_active', true)->first();
        if ($dbGateway) {
            return $dbGateway->settings ?? [];
        }

        // 2. Check Config (which includes ENV via env())
        return config("messto.gateways.{$name}", []);
    }

    public function getActiveDrivers(): array
    {
        $dbDrivers = MesstoGateway::where('is_active', true)->orderBy('is_default', 'desc')->get();

        if ($dbDrivers->isNotEmpty()) {
            return $dbDrivers->pluck('driver')->toArray();
        }

        return [config('messto.default_gateway', 'melipayamak')];
    }
}
