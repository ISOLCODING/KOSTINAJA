<?php

namespace App\Filament\Pemilik\Resources\KostResource\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Table;

class KostTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('main_photo')
                    ->circular()
                    ->width(60),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('city')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        'mixed' => 'warning',
                    }),
                TextColumn::make('price_monthly')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('available_rooms')
                    ->sortable(),
                IconColumn::make('featured')
                    ->boolean(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'active' => 'success',
                        'inactive' => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('city'),
                SelectFilter::make('type')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'mixed' => 'Mixed',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
