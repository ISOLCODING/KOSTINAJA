<?php

namespace App\Filament\Admin\Resources\ReviewResource\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->schema([
                        Select::make('user_id')->relationship('user', 'name')->readonly(),
                        Select::make('kost_id')->relationship('kost', 'name')->readonly(),
                        TextInput::make('rating')->numeric()->readonly(),
                    ]),
                Textarea::make('comment')->readonly()->columnSpanFull(),
                Textarea::make('reply')->placeholder('Write a public reply...')->columnSpanFull(),
            ]);
    }
}
