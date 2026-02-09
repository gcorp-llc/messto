<?php

namespace Gcorpllc\Messto\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Gcorpllc\Messto\Filament\Resources\MesstoGatewayResource;
use Gcorpllc\Messto\Filament\Resources\MesstoMessageResource;

class MesstoPlugin implements Plugin
{
    public function getId(): string
    {
        return 'messto';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            MesstoGatewayResource::class,
            MesstoMessageResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
