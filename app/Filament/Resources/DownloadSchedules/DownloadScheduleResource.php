<?php

namespace App\Filament\Resources\DownloadSchedules;

use App\Filament\Resources\DownloadSchedules\Pages\CreateDownloadSchedule;
use App\Filament\Resources\DownloadSchedules\Pages\EditDownloadSchedule;
use App\Filament\Resources\DownloadSchedules\Pages\ListDownloadSchedules;
use App\Filament\Resources\DownloadSchedules\Schemas\DownloadScheduleForm;
use App\Filament\Resources\DownloadSchedules\Tables\DownloadSchedulesTable;
use App\Models\DownloadSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DownloadScheduleResource extends Resource
{
    protected static ?string $model = DownloadSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentArrowDown;
    protected static ?string $navigationLabel = 'Schedule for Download';
    // protected static string | UnitEnum | null $navigationGroup = 'Program Schedule';
    // protected static ?int $navigationSort = 1;
    
    public static function form(Schema $schema): Schema
    {
        return DownloadScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DownloadSchedulesTable::configure($table);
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
            'index' => ListDownloadSchedules::route('/'),
            'create' => CreateDownloadSchedule::route('/create'),
            'edit' => EditDownloadSchedule::route('/{record}/edit'),
        ];
    }
}
