<?php

namespace App\Filament\Resources\TkBuchungs;

use App\Filament\Resources\TkBuchungs\Pages\CreateTkBuchung;
use App\Filament\Resources\TkBuchungs\Pages\EditTkBuchung;
use App\Filament\Resources\TkBuchungs\Pages\ListTkBuchungs;
use App\Filament\Resources\TkBuchungs\Schemas\TkBuchungForm;
use App\Filament\Resources\TkBuchungs\Tables\TkBuchungsTable;
use App\Models\TkBuchung;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TkBuchungResource extends Resource
{
    protected static ?string $model = TkBuchung::class;
    protected static ?string $modelLabel = 'Tk Buchung';
    protected static ?string $pluralModelLabel = 'Tk Buchungen';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nachname';

    public static function form(Schema $schema): Schema
    {
        return TkBuchungForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TkBuchungsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTkBuchungs::route('/'),
            'create' => CreateTkBuchung::route('/create'),
            'edit' => EditTkBuchung::route('/{record}/edit'),
        ];
    }
}
