<?php

namespace App\Filament\Resources\TkBuchungs\Pages;

use App\Filament\Resources\TkBuchungs\TkBuchungResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTkBuchung extends EditRecord
{
    protected static string $resource = TkBuchungResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
