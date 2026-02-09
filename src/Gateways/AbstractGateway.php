<?php

namespace Gcorpllc\Messto\Gateways;

use Gcorpllc\Messto\Contracts\GatewayInterface;
use GuzzleHttp\Client;

abstract class AbstractGateway implements GatewayInterface
{
    protected array $config;
    protected Client $client;

    public function __construct(array $config = [])
    {
        $this->config = $config;
        $this->client = new Client([
            'timeout' => 10,
            'verify' => false, // Some Iranian gateways might have SSL issues
        ]);
    }

    protected function success(string $trackingCode, $response = null): array
    {
        return [
            'success' => true,
            'tracking_code' => $trackingCode,
            'response' => $response,
        ];
    }

    protected function failure(string $error, $response = null): array
    {
        return [
            'success' => false,
            'error' => $error,
            'response' => $response,
        ];
    }
}
