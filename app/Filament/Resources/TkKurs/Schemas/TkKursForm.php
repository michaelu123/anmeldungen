<?php

namespace App\Filament\Resources\TkKurs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TkKursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nummer')
                    ->required(),
                TextInput::make('notiz'),
                Textarea::make('titel')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('datum')
                    ->required(),
                TextInput::make('kursplätze')
                    ->required()
                    ->numeric(),
                TextInput::make('restplätze')
                    ->required()
                    ->numeric(),
                TextInput::make('leiter')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('leiter2')
                    ->columnSpanFull(),
                TextInput::make('kommentar'),
            ]);
    }
}
