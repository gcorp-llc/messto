<?php

namespace Gcorpllc\Messto\Gateways;

use Illuminate\Support\Facades\Log;

class LogDriver extends AbstractGateway
{
    public function send(string $to, string $message): array
    {
        Log::info("Messto LogDriver [Send]: To={$to}, Message={$message}");

        return $this->success('log-fake-' . uniqid(), [
            'driver' => 'log',
            'to' => $to,
            'message' => $message,
        ]);
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        Log::info("Messto LogDriver [Pattern]: To={$to}, Pattern={$pattern}, Params=" . json_encode($params));

        return $this->success('log-fake-' . uniqid(), [
            'driver' => 'log',
            'to' => $to,
            'pattern' => $pattern,
            'params' => $params,
        ]);
    }

    public function sendOtp(string $to, string $code): array
    {
        Log::info("Messto LogDriver [OTP]: To={$to}, Code={$code}");

        return $this->success('log-fake-' . uniqid(), [
            'driver' => 'log',
            'to' => $to,
            'code' => $code,
        ]);
    }

    public function getBalance(): float|string
    {
        return 999999.00;
    }
}
