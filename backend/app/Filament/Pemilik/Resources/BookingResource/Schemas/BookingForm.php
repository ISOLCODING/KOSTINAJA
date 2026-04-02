<?php

namespace App\Filament\Pemilik\Resources\BookingResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        TextInput::make('booking_code')->readonly(),
                        TextInput::make('user.name')->label('Tenant')->readonly(),
                        TextInput::make('kost.name')->readonly(),
                    ]),
                Grid::make(2)
                    ->schema([
                        TextInput::make('started_at')->readonly(),
                        TextInput::make('ended_at')->readonly(),
                    ]),
                Grid::make(3)
                    ->schema([
                        TextInput::make('base_price')->numeric()->prefix('Rp')->readonly(),
                        TextInput::make('discount')->numeric()->prefix('Rp')->readonly(),
                        TextInput::make('final_price')->numeric()->prefix('Rp')->readonly(),
                    ]),
                FileUpload::make('payment_proof')
                    ->image()
                    ->readonly()
                    ->directory('payments')
                    ->columnSpanFull(),
            ]);
    }
}
