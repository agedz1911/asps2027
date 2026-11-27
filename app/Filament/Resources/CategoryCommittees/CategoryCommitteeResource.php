<?php

namespace App\Filament\Resources\CategoryCommittees;

use App\Filament\Resources\CategoryCommittees\Pages\CreateCategoryCommittee;
use App\Filament\Resources\CategoryCommittees\Pages\EditCategoryCommittee;
use App\Filament\Resources\CategoryCommittees\Pages\ListCategoryCommittees;
use App\Filament\Resources\CategoryCommittees\Schemas\CategoryCommitteeForm;
use App\Filament\Resources\CategoryCommittees\Tables\CategoryCommitteesTable;
use App\Models\CategoryCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryCommitteeResource extends Resource
{
    protected static ?string $model = CategoryCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;
    protected static string | UnitEnum | null $navigationGroup = 'Master Categories';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Category Committees';

    public static function form(Schema $schema): Schema
    {
        return CategoryCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryCommitteesTable::configure($table);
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
            'index' => ListCategoryCommittees::route('/'),
            'create' => CreateCategoryCommittee::route('/create'),
            'edit' => EditCategoryCommittee::route('/{record}/edit'),
        ];
    }
}
