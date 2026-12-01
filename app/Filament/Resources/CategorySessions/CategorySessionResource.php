<?php

namespace App\Filament\Resources\CategorySessions;

use App\Filament\Resources\CategorySessions\Pages\CreateCategorySession;
use App\Filament\Resources\CategorySessions\Pages\EditCategorySession;
use App\Filament\Resources\CategorySessions\Pages\ListCategorySessions;
use App\Filament\Resources\CategorySessions\Schemas\CategorySessionForm;
use App\Filament\Resources\CategorySessions\Tables\CategorySessionsTable;
use App\Models\CategorySession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategorySessionResource extends Resource
{
    protected static ?string $model = CategorySession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PresentationChartLine;
    protected static string|UnitEnum|null $navigationGroup = 'Master Categories';
    public static function form(Schema $schema): Schema
    {
        return CategorySessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategorySessionsTable::configure($table);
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
            'index' => ListCategorySessions::route('/'),
            'create' => CreateCategorySession::route('/create'),
            'edit' => EditCategorySession::route('/{record}/edit'),
        ];
    }
}
