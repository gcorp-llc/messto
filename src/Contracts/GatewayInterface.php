<?php

namespace Gcorpllc\Messto\Contracts;

interface GatewayInterface
{
    /**
     * Send a simple message.
     */
    public function send(string $to, string $message): array;

    /**
     * Send a message using a pattern/template.
     */
    public function sendPattern(string $to, string $pattern, array $params): array;

    /**
     * Send an OTP code.
     */
    public function sendOtp(string $to, string $code): array;

    /**
     * Get account balance.
     */
    public function getBalance(): float|string;
}
