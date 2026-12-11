<?php

namespace App\Filament\Resources\Komputers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KomputerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tipe_pc_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nama_pc')
                    ->required(),
                TextInput::make('gambar')
                    ->default(null),
                Select::make('status')
                    ->options(['tersedia' => 'Tersedia', 'dipakai' => 'Dipakai', 'rusak' => 'Rusak'])
                    ->default('tersedia')
                    ->required(),
                Textarea::make('spesifikasi')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
