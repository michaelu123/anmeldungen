<?php

namespace App\Filament\Resources\TkKurs\Pages;

use App\Filament\Resources\TkKurs\TkKursResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkKurs extends ListRecords
{
    protected static string $resource = TkKursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
