<?php

namespace App\Filament\Resources\TipePcs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TipePcForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_tipe_pc')
                    ->required(),
            ]);
    }
}
