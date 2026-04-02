<?php

namespace App\Filament\Admin\Resources\NotificationResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class NotificationsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->searchable(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('message')->limit(50),
                IconColumn::make('is_read')->boolean()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('user_id')->relationship('user', 'name'),
                TernaryFilter::make('is_read'),
            ])
            ->actions([
                DeleteAction::make(),
            ]);
    }
}
