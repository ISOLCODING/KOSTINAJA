<?php

namespace App\Filament\Admin\Resources\SettingResource\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SettingsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->searchable()->weight('bold'),
                TextColumn::make('value')->limit(50),
                TextColumn::make('group')->badge()->color('info'),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')->options([
                    'general' => 'General',
                    'branding' => 'Branding',
                    'payment' => 'Payment',
                ]),
            ])
            ->actions([
                EditAction::make(),
            ]);
    }
}
