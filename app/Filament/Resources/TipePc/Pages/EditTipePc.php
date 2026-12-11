<?php

namespace App\Filament\Resources\TipePcs\Pages;

use App\Filament\Resources\TipePcs\TipePcResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTipePc extends EditRecord
{
    protected static string $resource = TipePcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
