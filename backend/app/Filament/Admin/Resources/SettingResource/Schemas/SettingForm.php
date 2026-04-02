<?php

namespace App\Filament\Admin\Resources\SettingResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')->required()->unique(ignoreRecord: true),
                TextInput::make('value')->required(),
                TextInput::make('group')->default('general'),
            ]);
    }
}
