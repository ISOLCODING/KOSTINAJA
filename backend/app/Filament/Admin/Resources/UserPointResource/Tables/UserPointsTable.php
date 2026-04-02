<?php

namespace App\Filament\Admin\Resources\UserPointResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserPointsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Tenant')
                    ->searchable(),
                TextColumn::make('balance')
                    ->sortable()
                    ->suffix(' Points')
                    ->weight('bold'),
                TextColumn::make('last_transaction_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\EditAction::make(),
            ]);
    }
}
