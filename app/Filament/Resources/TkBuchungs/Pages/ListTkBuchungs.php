<?php

namespace App\Filament\Resources\TkBuchungs\Pages;

use App\Filament\Resources\TkBuchungs\TkBuchungResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkBuchungs extends ListRecords
{
    protected static string $resource = TkBuchungResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
