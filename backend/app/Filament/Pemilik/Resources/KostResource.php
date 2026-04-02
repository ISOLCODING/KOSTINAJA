<?php

namespace App\Filament\Pemilik\Resources;

use App\Filament\Pemilik\Resources\KostResource\Pages;
use App\Filament\Pemilik\Resources\KostResource\Schemas\KostForm;
use App\Filament\Pemilik\Resources\KostResource\Tables\KostTable;
use App\Models\Kost;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use UnitEnum;

class KostResource extends Resource
{
    protected static ?string $model = Kost::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';
    protected static string|UnitEnum|null $navigationGroup = 'My Properties';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return KostForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return KostTable::make($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('owner_id', auth()->id());
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKosts::route('/'),
            'create' => Pages\CreateKost::route('/create'),
            'edit' => Pages\EditKost::route('/{record}/edit'),
        ];
    }
}
