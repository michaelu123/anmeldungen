<?php

namespace App\Filament\Resources\TkKurs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TkKursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nummer')
                    ->searchable(),
                TextColumn::make('notiz'),
                TextColumn::make('titel')
                    ->searchable(),
                TextColumn::make('datum')
                    ->date()
                    ->sortable(),
                TextColumn::make('kursplätze')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('restplätze')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('leiter')
                    ->searchable(),
                TextColumn::make('leiter2')
                    ->searchable(),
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
