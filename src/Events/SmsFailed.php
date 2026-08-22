<?php

namespace Gcorpllc\Messto\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SmsFailed
{
    use Dispatchable, SerializesModels;

    public string $recipient;
    public ?string $driver;
    public array $lastResult;
    public ?string $message;

    public function __construct(string $recipient, ?string $driver, array $lastResult, ?string $message = null)
    {
        $this->recipient = $recipient;
        $this->driver = $driver;
        $this->lastResult = $lastResult;
        $this->message = $message;
    }
}
