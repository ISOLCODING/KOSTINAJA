<?php

namespace App\Filament\Pemilik\Resources;

use App\Filament\Pemilik\Resources\ReviewResource\Pages;
use App\Filament\Pemilik\Resources\ReviewResource\Tables\ReviewTable;
use App\Models\Review;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use UnitEnum;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-star';
    protected static string|UnitEnum|null $navigationGroup = 'My Properties';
    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return ReviewTable::make($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('kost', fn (Builder $query) => 
                $query->where('owner_id', auth()->id())
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
        ];
    }
}
