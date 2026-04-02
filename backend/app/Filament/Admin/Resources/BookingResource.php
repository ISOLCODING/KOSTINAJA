<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BookingResource\Pages;
use App\Filament\Admin\Resources\BookingResource\Schemas\BookingForm;
use App\Filament\Admin\Resources\BookingResource\Tables\BookingTable;
use App\Models\Booking;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static string|UnitEnum|null $navigationGroup = 'Transaction Management';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return BookingForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingTable::make($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'view' => Pages\ViewBooking::route('/{record}'),
        ];
    }
}
