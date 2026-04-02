<?php

namespace App\Filament\Pemilik\Resources\KostResource\Pages;

use App\Filament\Pemilik\Resources\KostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKosts extends ListRecords
{
    protected static string $resource = KostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
