<?php

namespace Gcorpllc\Messto\Jobs;

use Gcorpllc\Messto\Facades\Messto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string|array $recipient;
    public ?string $message;
    public ?string $pattern;
    public array $params;
    public ?string $driver;
    public bool $isOtp;

    public function __construct(
        string|array $recipient,
        ?string $message = null,
        ?string $pattern = null,
        array $params = [],
        ?string $driver = null,
        bool $isOtp = false
    ) {
        $this->recipient = $recipient;
        $this->message = $message;
        $this->pattern = $pattern;
        $this->params = $params;
        $this->driver = $driver;
        $this->isOtp = $isOtp;
    }

    public function handle(): void
    {
        $pending = Messto::to($this->recipient);

        if ($this->driver) {
            $pending->driver($this->driver);
        }

        if ($this->isOtp && isset($this->params['code'])) {
            $pending->otp($this->params['code']);
        } elseif ($this->pattern) {
            $pending->pattern($this->pattern)->params($this->params);
        } elseif ($this->message) {
            $pending->message($this->message);
        }

        if (is_array($this->recipient)) {
            $pending->bulkSend();
        } else {
            $pending->send();
        }
    }
}
