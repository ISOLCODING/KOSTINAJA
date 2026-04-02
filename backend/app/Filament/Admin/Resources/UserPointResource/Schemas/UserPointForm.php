<?php

namespace App\Filament\Admin\Resources\UserPointResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserPointForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user.name')
                    ->label('Tenant')
                    ->readonly(),
                TextInput::make('balance')
                    ->numeric()
                    ->required()
                    ->prefix('Points'),
                TextInput::make('last_transaction_at')
                    ->readonly(),
            ]);
    }
}
