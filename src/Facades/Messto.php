<?php

namespace Gcorpllc\Messto\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Gcorpllc\Messto\Messto to(string $recipient)
 * @method static \Gcorpllc\Messto\Messto message(string $message)
 * @method static \Gcorpllc\Messto\Messto pattern(string $pattern)
 * @method static \Gcorpllc\Messto\Messto params(array $params)
 * @method static \Gcorpllc\Messto\Messto otp(string $code)
 * @method static \Gcorpllc\Messto\Messto driver(string $driver)
 * @method static array send()
 *
 * @see \Gcorpllc\Messto\Messto
 */
class Messto extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'messto';
    }
}
