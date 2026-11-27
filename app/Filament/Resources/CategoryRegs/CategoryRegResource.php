<?php

namespace App\Filament\Resources\CategoryRegs;

use App\Filament\Resources\CategoryRegs\Pages\CreateCategoryReg;
use App\Filament\Resources\CategoryRegs\Pages\EditCategoryReg;
use App\Filament\Resources\CategoryRegs\Pages\ListCategoryRegs;
use App\Filament\Resources\CategoryRegs\Schemas\CategoryRegForm;
use App\Filament\Resources\CategoryRegs\Tables\CategoryRegsTable;
use App\Models\CategoryReg;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryRegResource extends Resource
{
    protected static ?string $model = CategoryReg::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;

    protected static string|UnitEnum|null $navigationGroup = 'Master Categories';

    protected static ?string $navigationLabel = 'Category Registration';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CategoryRegForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryRegsTable::configure($table);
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
            'index' => ListCategoryRegs::route('/'),
            'create' => CreateCategoryReg::route('/create'),
            'edit' => EditCategoryReg::route('/{record}/edit'),
        ];
    }
}
