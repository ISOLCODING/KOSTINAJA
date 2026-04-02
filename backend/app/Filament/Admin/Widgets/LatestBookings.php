<?php

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Resources\BookingResource;
use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBookings extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('booking_code')->weight('bold'),
                Tables\Columns\TextColumn::make('kost.name'),
                Tables\Columns\TextColumn::make('user.name')->label('Tenant'),
                Tables\Columns\TextColumn::make('final_price')->money('IDR'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ]);
    }
}
