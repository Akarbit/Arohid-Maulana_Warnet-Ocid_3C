<?php

namespace App\Filament\Resources\TipePcs;

use App\Filament\Resources\TipePcs\Pages\CreateTipePc;
use App\Filament\Resources\TipePcs\Pages\EditTipePc;
use App\Filament\Resources\TipePcs\Pages\ListTipePcs;
use App\Filament\Resources\TipePcs\Schemas\TipePcForm;
use App\Filament\Resources\TipePcs\Tables\TipePcsTable;
use App\Models\TipePc;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TipePcResource extends Resource
{
    protected static ?string $model = TipePc::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_tipe_pc';

    public static function form(Schema $schema): Schema
    {
        return TipePcForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TipePcsTable::configure($table);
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
            'index' => ListTipePcs::route('/'),
            'create' => CreateTipePc::route('/create'),
            'edit' => EditTipePc::route('/{record}/edit'),
        ];
    }
}
