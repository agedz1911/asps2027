<?php

namespace App\Filament\Resources\CategoryGuidelineAbstracts;

use App\Filament\Resources\CategoryGuidelineAbstracts\Pages\CreateCategoryGuidelineAbstract;
use App\Filament\Resources\CategoryGuidelineAbstracts\Pages\EditCategoryGuidelineAbstract;
use App\Filament\Resources\CategoryGuidelineAbstracts\Pages\ListCategoryGuidelineAbstracts;
use App\Filament\Resources\CategoryGuidelineAbstracts\Schemas\CategoryGuidelineAbstractForm;
use App\Filament\Resources\CategoryGuidelineAbstracts\Tables\CategoryGuidelineAbstractsTable;
use App\Models\CategoryGuidelineAbstract;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryGuidelineAbstractResource extends Resource
{
    protected static ?string $model = CategoryGuidelineAbstract::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;
    protected static ?string $navigationLabel = 'Category Abstract';
    protected static string | UnitEnum | null $navigationGroup = 'Master Categories';
    public static function form(Schema $schema): Schema
    {
        return CategoryGuidelineAbstractForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryGuidelineAbstractsTable::configure($table);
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
            'index' => ListCategoryGuidelineAbstracts::route('/'),
            'create' => CreateCategoryGuidelineAbstract::route('/create'),
            'edit' => EditCategoryGuidelineAbstract::route('/{record}/edit'),
        ];
    }
}
