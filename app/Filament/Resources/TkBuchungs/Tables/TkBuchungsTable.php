<?php

namespace App\Filament\Resources\TkBuchungs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TkBuchungsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('zeitstempel')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('notiz'),
                TextColumn::make('email')
                    ->label('Email Addresse')
                    ->searchable(),
                TextColumn::make('mitgliedsnummer')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kursnummer')
                    ->searchable(),
                TextColumn::make('anrede')
                    ->searchable(),
                TextColumn::make('vorname')
                    ->searchable(),
                TextColumn::make('nachname')
                    ->searchable(),
                TextColumn::make('postleitzahl')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ort')
                    ->searchable(),
                TextColumn::make('strasse_nr')
                    ->label('Strasse Nummer')
                    ->searchable(),
                TextColumn::make('telefonnr')
                    ->label('Telefon')
                    ->searchable(),
                TextColumn::make('kontoinhaber')
                    ->searchable(),
                TextColumn::make('bank')
                    ->searchable(),
                TextColumn::make('iban')
                    ->searchable(),
                IconColumn::make('lastschriftok')
                    ->label('Lastschrift-Zustimmung')
                    ->boolean(),
                TextColumn::make('eingezogen')
                    ->date()
                    ->sortable(),
                TextColumn::make('betrag')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kommentar'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
