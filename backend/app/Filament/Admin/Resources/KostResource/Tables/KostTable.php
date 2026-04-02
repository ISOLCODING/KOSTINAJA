<?php

namespace App\Filament\Admin\Resources\KostResource\Tables;

use App\Models\Kost;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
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
                TextColumn::make('owner.name')
                    ->searchable(),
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
                TextColumn::make('average_rating')
                    ->label('Rating')
                    ->state(fn ($record) => $record->reviews_avg_rating ?? 0)
                    ->suffix(' / 5'),
            ])
            ->filters([
                SelectFilter::make('owner_id')
                    ->relationship('owner', 'name'),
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
                TernaryFilter::make('featured'),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                Action::make('approve')
                    ->action(fn (Kost $record) => $record->update(['status' => 'active']))
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->hidden(fn ($record) => $record->status === 'active'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('approveAll')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['status' => 'active']))
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation(),
                ]),
            ]);
    }
}
