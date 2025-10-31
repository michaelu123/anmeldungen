<?php

namespace App\Filament\Resources\TkKurs\Pages;

use App\Filament\Resources\TkKurs\TkKursResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTkKurs extends EditRecord
{
    protected static string $resource = TkKursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
