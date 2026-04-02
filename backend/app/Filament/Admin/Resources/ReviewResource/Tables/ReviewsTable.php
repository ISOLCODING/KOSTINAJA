<?php

namespace App\Filament\Admin\Resources\ReviewResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Tenant')->searchable(),
                TextColumn::make('kost.name')->label('Property')->searchable(),
                TextColumn::make('rating')->badge()->color('warning'),
                TextColumn::make('comment')->limit(50),
                TextColumn::make('reply')->limit(30),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('rating')->options([
                    '5' => '5 Stars',
                    '4' => '4 Stars',
                    '3' => '3 Stars',
                    '2' => '2 Stars',
                    '1' => '1 Star',
                ]),
            ])
            ->actions([
                EditAction::make()->label('Reply'),
                DeleteAction::make(),
            ]);
    }
}
