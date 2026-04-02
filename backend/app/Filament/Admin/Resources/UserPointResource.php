<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserPointResource\Pages;
use App\Filament\Admin\Resources\UserPointResource\Schemas\UserPointForm;
use App\Filament\Admin\Resources\UserPointResource\Tables\UserPointsTable;
use App\Models\UserPoints;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class UserPointResource extends Resource
{
    protected static ?string $model = UserPoints::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-gift';
    protected static string|UnitEnum|null $navigationGroup = 'Transaction Management';
    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return UserPointForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return UserPointsTable::make($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserPoints::route('/'),
        ];
    }
}
