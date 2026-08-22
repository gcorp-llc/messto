<?php

namespace Gcorpllc\Messto\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProviderFailedOver
{
    use Dispatchable, SerializesModels;

    public string $recipient;
    public string $failedDriver;
    public string $fallbackDriver;
    public string $reason;

    public function __construct(string $recipient, string $failedDriver, string $fallbackDriver, string $reason)
    {
        $this->recipient = $recipient;
        $this->failedDriver = $failedDriver;
        $this->fallbackDriver = $fallbackDriver;
        $this->reason = $reason;
    }
}
