<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FacilityResource\Pages;
use App\Filament\Admin\Resources\FacilityResource\Schemas\FacilityForm;
use App\Filament\Admin\Resources\FacilityResource\Tables\FacilitiesTable;
use App\Models\Facility;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class FacilityResource extends Resource
{
    protected static ?string $model = Facility::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-queue-list';
    protected static string|UnitEnum|null $navigationGroup = 'Kost Management';
    protected static ?int $navigationSort = 15;

    public static function form(Schema $schema): Schema
    {
        return FacilityForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return FacilitiesTable::make($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacilities::route('/'),
            'create' => Pages\CreateFacility::route('/create'),
            'edit' => Pages\EditFacility::route('/{record}/edit'),
        ];
    }
}
