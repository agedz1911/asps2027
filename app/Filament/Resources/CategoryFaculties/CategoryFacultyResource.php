<?php

namespace App\Filament\Resources\CategoryFaculties;

use App\Filament\Resources\CategoryFaculties\Pages\CreateCategoryFaculty;
use App\Filament\Resources\CategoryFaculties\Pages\EditCategoryFaculty;
use App\Filament\Resources\CategoryFaculties\Pages\ListCategoryFaculties;
use App\Filament\Resources\CategoryFaculties\Schemas\CategoryFacultyForm;
use App\Filament\Resources\CategoryFaculties\Tables\CategoryFacultiesTable;
use App\Models\CategoryFaculty;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryFacultyResource extends Resource
{
    protected static ?string $model = CategoryFaculty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::User;

    protected static string|UnitEnum|null $navigationGroup = 'Master Categories';

    public static function form(Schema $schema): Schema
    {
        return CategoryFacultyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryFacultiesTable::configure($table);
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
            'index' => ListCategoryFaculties::route('/'),
            'create' => CreateCategoryFaculty::route('/create'),
            'edit' => EditCategoryFaculty::route('/{record}/edit'),
        ];
    }
}
