<?php

namespace App\Filament\Resources\TipePcs\Pages;

use App\Filament\Resources\TipePcs\TipePcResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTipePcs extends ListRecords
{
    protected static string $resource = TipePcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
