<?php

namespace App\Filament\Resources\TkBuchungs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TkBuchungForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('zeitstempel')
                    ->required(),
                TextInput::make('notiz'),
                TextInput::make('email')
                    ->label('Email Addresse')
                    ->email()
                    ->required(),
                TextInput::make('mitgliedsnummer')
                    ->numeric(),
                TextInput::make('kursnummer')
                    ->required(),
                TextInput::make('anrede')
                    ->required(),
                TextInput::make('vorname')
                    ->required(),
                TextInput::make('nachname')
                    ->required(),
                TextInput::make('postleitzahl')
                    ->required()
                    ->numeric(),
                TextInput::make('ort')
                    ->required(),
                TextInput::make('strasse_nr')
                    ->label('Strasse Nummer')
                    ->required(),
                TextInput::make('telefonnr')
                    ->label('Telefon')
                    ->tel()
                    ->required(),
                TextInput::make('kontoinhaber')
                    ->required(),
                TextInput::make('bank')
                    ->required(),
                TextInput::make('iban')
                    ->required(),
                Toggle::make('lastschriftok')
                    ->label('Lastschrift-Zustimmung')
                    ->required(),
                DatePicker::make('eingezogen'),
                TextInput::make('betrag')
                    ->numeric(),
                TextInput::make('kommentar'),
            ]);
    }
}
