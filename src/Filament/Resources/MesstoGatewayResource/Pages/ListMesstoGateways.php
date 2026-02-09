<?php

namespace Gcorpllc\Messto\Filament\Resources\MesstoGatewayResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Gcorpllc\Messto\Filament\Resources\MesstoGatewayResource;

class ListMesstoGateways extends ListRecords
{
    protected static string $resource = MesstoGatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
