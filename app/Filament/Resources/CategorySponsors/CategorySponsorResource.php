<?php

namespace App\Filament\Resources\CategorySponsors;

use App\Filament\Resources\CategorySponsors\Pages\CreateCategorySponsor;
use App\Filament\Resources\CategorySponsors\Pages\EditCategorySponsor;
use App\Filament\Resources\CategorySponsors\Pages\ListCategorySponsors;
use App\Filament\Resources\CategorySponsors\Schemas\CategorySponsorForm;
use App\Filament\Resources\CategorySponsors\Tables\CategorySponsorsTable;
use App\Models\CategorySponsor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategorySponsorResource extends Resource
{
    protected static ?string $model = CategorySponsor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowPath;
    protected static string|UnitEnum|null $navigationGroup = 'Master Categories';

    protected static ?string $navigationLabel = 'Category Sponsors';
    public static function form(Schema $schema): Schema
    {
        return CategorySponsorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategorySponsorsTable::configure($table);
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
            'index' => ListCategorySponsors::route('/'),
            'create' => CreateCategorySponsor::route('/create'),
            'edit' => EditCategorySponsor::route('/{record}/edit'),
        ];
    }
}
