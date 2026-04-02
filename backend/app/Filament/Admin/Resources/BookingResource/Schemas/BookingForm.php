<?php

namespace App\Filament\Admin\Resources\BookingResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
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
                        Select::make('user_id')->relationship('user', 'name')->searchable()->readonly(),
                        Select::make('kost_id')->relationship('kost', 'name')->searchable()->readonly(),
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
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required(),
                FileUpload::make('payment_proof')
                    ->image()
                    ->directory('payments')
                    ->columnSpanFull()
                    ->readonly(),
            ]);
    }
}
