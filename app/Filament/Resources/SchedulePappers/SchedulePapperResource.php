<?php

namespace App\Filament\Resources\SchedulePappers;

use App\Filament\Resources\SchedulePappers\Pages\CreateSchedulePapper;
use App\Filament\Resources\SchedulePappers\Pages\EditSchedulePapper;
use App\Filament\Resources\SchedulePappers\Pages\ListSchedulePappers;
use App\Filament\Resources\SchedulePappers\Schemas\SchedulePapperForm;
use App\Filament\Resources\SchedulePappers\Tables\SchedulePappersTable;
use App\Models\SchedulePapper;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchedulePapperResource extends Resource
{
    protected static ?string $model = SchedulePapper::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PresentationChartBar;

    protected static ?string $navigationLabel = 'Schedule FreePapers';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    public static function form(Schema $schema): Schema
    {
        return SchedulePapperForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchedulePappersTable::configure($table);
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
            'index' => ListSchedulePappers::route('/'),
            'create' => CreateSchedulePapper::route('/create'),
            'edit' => EditSchedulePapper::route('/{record}/edit'),
        ];
    }
}
