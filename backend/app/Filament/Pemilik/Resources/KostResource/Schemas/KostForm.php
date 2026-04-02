<?php

namespace App\Filament\Pemilik\Resources\KostResource\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class KostForm
{
    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Informasi Dasar')
                        ->schema([
                            TextInput::make('owner_id')
                                ->hidden()
                                ->default(auth()->id())
                                ->required(),
                            TextInput::make('name')
                                ->required()
                                ->maxLength(100)
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (string $operation, $state, $set) => 
                                    $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                            TextInput::make('slug')
                                ->readonly()
                                ->required(),
                            TextInput::make('city')
                                ->required(),
                            TextInput::make('district'),
                            Textarea::make('address')
                                ->required()
                                ->columnSpanFull(),
                        ]),
                    Step::make('Detail Kost')
                        ->schema([
                            Select::make('type')
                                ->options([
                                    'male' => 'Male',
                                    'female' => 'Female',
                                    'mixed' => 'Mixed',
                                ])
                                ->required(),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('total_rooms')
                                        ->numeric()
                                        ->minValue(1)
                                        ->required(),
                                    TextInput::make('available_rooms')
                                        ->numeric()
                                        ->minValue(0)
                                        ->required(),
                                ]),
                            Grid::make(3)
                                ->schema([
                                    TextInput::make('price_monthly')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->required(),
                                    TextInput::make('price_weekly')
                                        ->numeric()
                                        ->prefix('Rp'),
                                    TextInput::make('price_daily')
                                        ->numeric()
                                        ->prefix('Rp'),
                                ]),
                        ]),
                    Step::make('Fasilitas')
                        ->schema([
                            CheckboxList::make('facilities')
                                ->relationship('facilities', 'name')
                                ->columns(4)
                        ]),
                    Step::make('Media')
                        ->schema([
                            FileUpload::make('main_photo')
                                ->image()
                                ->directory('kost'),
                            FileUpload::make('gallery_photos')
                                ->multiple()
                                ->image()
                                ->directory('kost/gallery'),
                        ]),
                    Step::make('Deskripsi & SEO')
                        ->schema([
                            RichEditor::make('description')
                                ->required(),
                            Textarea::make('rules'),
                            TextInput::make('meta_title'),
                            Textarea::make('meta_description'),
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
