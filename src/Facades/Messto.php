<?php

namespace Gcorpllc\Messto\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Gcorpllc\Messto\Messto to(string|array $recipient)
 * @method static \Gcorpllc\Messto\Testing\MesstoFake fake()
 * @method static void extend(string $driver, \Closure $callback)
 * @method static \Gcorpllc\Messto\Messto driver(string $driver)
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
