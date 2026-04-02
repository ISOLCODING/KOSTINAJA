<?php

namespace App\Filament\Admin\Resources\UserResource\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class UserForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Informasi Pribadi')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('email')
                                    ->required()
                                    ->email()
                                    ->unique(ignoreRecord: true),
                                TextInput::make('password')
                                    ->password()
                                    ->confirmed()
                                    ->required(fn ($record) => $record === null)
                                    ->dehydrated(fn ($state) => filled($state))
                                    ->hiddenOn('edit'),
                                TextInput::make('password_confirmation')
                                    ->password()
                                    ->required(fn ($record) => $record === null)
                                    ->hiddenOn('edit'),
                                TextInput::make('phone')
                                    ->required()
                                    ->tel()
                                    ->placeholder('+62...'),
                                Textarea::make('address')
                                    ->rows(3),
                                FileUpload::make('avatar')
                                    ->image()
                                    ->directory('avatars')
                                    ->circle()
                            ]),
                        Tab::make('Role & Permission')
                            ->schema([
                                Select::make('roles')
                                    ->multiple()
                                    ->relationship('roles', 'name')
                                    ->preload(),
                                CheckboxList::make('permissions')
                                    ->multiple()
                                    ->relationship('permissions', 'name')
                                    ->columns(2)
                                    ->gridDirection('vertical')
                            ]),
                        Tab::make('Status')
                            ->schema([
                                Select::make('status')
                                    ->options([
                                        'active' => 'Active',
                                        'inactive' => 'Inactive',
                                        'banned' => 'Banned',
                                    ])
                                    ->default('active')
                                    ->required(),
                                DateTimePicker::make('last_login_at')
                                    ->readonly(),
                                DateTimePicker::make('created_at')
                                    ->readonly(),
                            ])
                    ])->columnSpanFull()
            ]);
    }
}
