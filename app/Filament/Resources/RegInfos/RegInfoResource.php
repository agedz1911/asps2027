<?php

namespace App\Filament\Resources\RegInfos;

use App\Filament\Resources\RegInfos\Pages\CreateRegInfo;
use App\Filament\Resources\RegInfos\Pages\EditRegInfo;
use App\Filament\Resources\RegInfos\Pages\ListRegInfos;
use App\Filament\Resources\RegInfos\Schemas\RegInfoForm;
use App\Filament\Resources\RegInfos\Tables\RegInfosTable;
use App\Models\RegInfo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RegInfoResource extends Resource
{
    protected static ?string $model = RegInfo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?string $navigationLabel = 'Registration Information';

    // protected static string|UnitEnum|null $navigationGroup = 'Registration';

    // protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return RegInfoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegInfosTable::configure($table);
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
            'index' => ListRegInfos::route('/'),
            'create' => CreateRegInfo::route('/create'),
            'edit' => EditRegInfo::route('/{record}/edit'),
        ];
    }
}
