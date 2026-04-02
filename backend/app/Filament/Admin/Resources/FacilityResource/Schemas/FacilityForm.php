<?php

namespace App\Filament\Admin\Resources\FacilityResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('icon')
                    ->placeholder('heroicon-o-...')
                    ->required(),
            ]);
    }
}
