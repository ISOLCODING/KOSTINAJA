<?php

namespace App\Filament\Admin\Resources\ActivityLogResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;

class ActivityLogTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_name')->badge(),
                TextColumn::make('description')->searchable(),
                TextColumn::make('subject_type')->toggleable(),
                TextColumn::make('causer.name')->label('User'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('log_name')->options([
                    'default' => 'Default',
                    'auth' => 'Auth',
                    'booking' => 'Booking',
                    'kost' => 'Kost',
                ]),
            ])
            ->actions([
                ViewAction::make(),
            ]);
    }
}
