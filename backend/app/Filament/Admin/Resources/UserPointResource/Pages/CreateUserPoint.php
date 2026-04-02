<?php

namespace App\Filament\Admin\Resources\UserPoints\Pages;

use App\Filament\Admin\Resources\UserPoints\UserPointResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserPoint extends CreateRecord
{
    protected static string $resource = UserPointResource::class;
}
