<?php

namespace Gcorpllc\Messto\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SmsSending
{
    use Dispatchable, SerializesModels;

    public string|array $recipient;
    public ?string $message;
    public ?string $pattern;
    public array $params;
    public ?string $driver;

    public function __construct(string|array $recipient, ?string $message = null, ?string $pattern = null, array $params = [], ?string $driver = null)
    {
        $this->recipient = $recipient;
        $this->message = $message;
        $this->pattern = $pattern;
        $this->params = $params;
        $this->driver = $driver;
    }
}
