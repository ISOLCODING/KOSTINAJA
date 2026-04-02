<?php

namespace App\Filament\Admin\Resources\BookingResource\Tables;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_code')->searchable()->weight('bold'),
                TextColumn::make('user.name')->label('Tenant')->searchable(),
                TextColumn::make('kost.name')->searchable(),
                TextColumn::make('final_price')->money('IDR')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                    }),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Action::make('confirm')
                    ->action(fn (Booking $record) => $record->update(['status' => 'confirmed']))
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->hidden(fn ($record) => $record->status !== 'pending'),
                Action::make('reject')
                    ->action(fn (Booking $record) => $record->update(['status' => 'rejected']))
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->hidden(fn ($record) => $record->status !== 'pending'),
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
