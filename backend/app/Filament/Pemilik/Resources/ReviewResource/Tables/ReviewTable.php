<?php

namespace App\Filament\Pemilik\Resources\ReviewResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;

class ReviewTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Tenant')->searchable(),
                TextColumn::make('kost.name')->label('Property')->searchable(),
                TextColumn::make('rating')->badge()->color('warning'),
                TextColumn::make('comment')->limit(50),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                ViewAction::make(),
            ]);
    }
}
