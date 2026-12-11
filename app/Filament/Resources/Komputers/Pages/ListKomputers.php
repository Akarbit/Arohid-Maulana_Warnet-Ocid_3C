<?php

namespace App\Filament\Resources\Komputers\Pages;

use App\Filament\Resources\Komputers\KomputerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKomputers extends ListRecords
{
    protected static string $resource = KomputerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
