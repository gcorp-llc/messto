<?php

namespace Gcorpllc\Messto\Filament\Resources\MesstoGatewayResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Gcorpllc\Messto\Filament\Resources\MesstoGatewayResource;

class EditMesstoGateway extends EditRecord
{
    protected static string $resource = MesstoGatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
