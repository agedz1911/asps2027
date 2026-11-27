<?php

namespace App\Filament\Resources\GuidelineAbstracts;

use App\Filament\Resources\GuidelineAbstracts\Pages\CreateGuidelineAbstract;
use App\Filament\Resources\GuidelineAbstracts\Pages\EditGuidelineAbstract;
use App\Filament\Resources\GuidelineAbstracts\Pages\ListGuidelineAbstracts;
use App\Filament\Resources\GuidelineAbstracts\Schemas\GuidelineAbstractForm;
use App\Filament\Resources\GuidelineAbstracts\Tables\GuidelineAbstractsTable;
use App\Models\GuidelineAbstract;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GuidelineAbstractResource extends Resource
{
    protected static ?string $model = GuidelineAbstract::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;
    // protected static ?string $navigationLabel = 'Category Abstract';
    // protected static string | UnitEnum | null $navigationGroup = 'Abstracts';
    
    public static function form(Schema $schema): Schema
    {
        return GuidelineAbstractForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuidelineAbstractsTable::configure($table);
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
            'index' => ListGuidelineAbstracts::route('/'),
            'create' => CreateGuidelineAbstract::route('/create'),
            'edit' => EditGuidelineAbstract::route('/{record}/edit'),
        ];
    }
}
