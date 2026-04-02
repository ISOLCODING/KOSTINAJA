<?php

namespace App\Filament\Pemilik\Resources;

use App\Filament\Pemilik\Resources\BookingResource\Pages;
use App\Filament\Pemilik\Resources\BookingResource\Schemas\BookingForm;
use App\Filament\Pemilik\Resources\BookingResource\Tables\BookingTable;
use App\Models\Booking;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';
    protected static string|UnitEnum|null $navigationGroup = 'My Transactions';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return BookingForm::schema($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingTable::make($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('kost', fn (Builder $query) => 
                $query->where('owner_id', auth()->id())
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'view' => Pages\ViewBooking::route('/{record}'),
        ];
    }
}
