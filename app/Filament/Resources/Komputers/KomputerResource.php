<?php

namespace App\Filament\Resources\Komputers;

use App\Filament\Resources\Komputers\Pages\CreateKomputer;
use App\Filament\Resources\Komputers\Pages\EditKomputer;
use App\Filament\Resources\Komputers\Pages\ListKomputers;
use App\Filament\Resources\Komputers\Schemas\KomputerForm;
use App\Filament\Resources\Komputers\Tables\KomputersTable;
use App\Models\Komputer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KomputerResource extends Resource
{
    protected static ?string $model = Komputer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_komputer';

    public static function form(Schema $schema): Schema
    {
        return KomputerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KomputersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKomputers::route('/'),
            'create' => CreateKomputer::route('/create'),
            'edit' => EditKomputer::route('/{record}/edit'),
        ];
    }
}
