<?php

namespace App\Filament\Resources\TkKurs;

use App\Filament\Resources\TkKurs\Pages\CreateTkKurs;
use App\Filament\Resources\TkKurs\Pages\EditTkKurs;
use App\Filament\Resources\TkKurs\Pages\ListTkKurs;
use App\Filament\Resources\TkKurs\Schemas\TkKursForm;
use App\Filament\Resources\TkKurs\Tables\TkKursTable;
use App\Models\TkKurs;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TkKursResource extends Resource
{
    protected static ?string $model = TkKurs::class;
    protected static ?string $modelLabel = 'Tk Kurs';
    protected static ?string $pluralModelLabel = 'Tk Kurse';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nummer';

    public static function form(Schema $schema): Schema
    {
        return TkKursForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TkKursTable::configure($table);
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
            'index' => ListTkKurs::route('/'),
            'create' => CreateTkKurs::route('/create'),
            'edit' => EditTkKurs::route('/{record}/edit'),
        ];
    }
}
