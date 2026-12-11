<?php

namespace App\Filament\Resources\Komputers\Pages;

use App\Filament\Resources\Komputers\KomputerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKomputer extends EditRecord
{
    protected static string $resource = KomputerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
