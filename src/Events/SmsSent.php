<?php

namespace Gcorpllc\Messto\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SmsSent
{
    use Dispatchable, SerializesModels;

    public string $recipient;
    public string $driver;
    public array $result;
    public ?string $message;
    public ?string $pattern;

    public function __construct(string $recipient, string $driver, array $result, ?string $message = null, ?string $pattern = null)
    {
        $this->recipient = $recipient;
        $this->driver = $driver;
        $this->result = $result;
        $this->message = $message;
        $this->pattern = $pattern;
    }
}
