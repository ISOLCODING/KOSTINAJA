<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KostResource\Pages;
use App\Filament\Admin\Resources\KostResource\Schemas\KostForm;
use App\Filament\Admin\Resources\KostResource\Tables\KostTable;
use App\Models\Kost;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BackedEnum;
use UnitEnum;

class KostResource extends Resource
{
    protected static ?string $model = Kost::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';
    protected static string|UnitEnum|null $navigationGroup = 'Kost Management';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return KostForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return KostTable::make($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKosts::route('/'),
            'create' => Pages\CreateKost::route('/create'),
            'edit' => Pages\EditKost::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
