<?php

namespace App\Filament\Resources\CategoryPappers;

use App\Filament\Resources\CategoryPappers\Pages\CreateCategoryPapper;
use App\Filament\Resources\CategoryPappers\Pages\EditCategoryPapper;
use App\Filament\Resources\CategoryPappers\Pages\ListCategoryPappers;
use App\Filament\Resources\CategoryPappers\Schemas\CategoryPapperForm;
use App\Filament\Resources\CategoryPappers\Tables\CategoryPappersTable;
use App\Models\CategoryPapper;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryPapperResource extends Resource
{
    protected static ?string $model = CategoryPapper::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentDuplicate;
    protected static ?string $navigationLabel = 'Category FreePapers';
    protected static string | UnitEnum | null $navigationGroup = 'Master Categories';

    public static function form(Schema $schema): Schema
    {
        return CategoryPapperForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryPappersTable::configure($table);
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
            'index' => ListCategoryPappers::route('/'),
            'create' => CreateCategoryPapper::route('/create'),
            'edit' => EditCategoryPapper::route('/{record}/edit'),
        ];
    }
}
