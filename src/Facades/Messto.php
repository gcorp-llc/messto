<?php

namespace Gcorpllc\Messto\Facades;

use Illuminate\Support\Facades\Facade;

class Messto extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'messto';
    }
}
