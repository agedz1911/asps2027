<?php

namespace App\Filament\Resources\MasterRooms;

use App\Filament\Resources\MasterRooms\Pages\CreateMasterRoom;
use App\Filament\Resources\MasterRooms\Pages\EditMasterRoom;
use App\Filament\Resources\MasterRooms\Pages\ListMasterRooms;
use App\Filament\Resources\MasterRooms\Schemas\MasterRoomForm;
use App\Filament\Resources\MasterRooms\Tables\MasterRoomsTable;
use App\Models\MasterRoom;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MasterRoomResource extends Resource
{
    protected static ?string $model = MasterRoom::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingLibrary;
    protected static string|UnitEnum|null $navigationGroup = 'Master Categories';
    public static function form(Schema $schema): Schema
    {
        return MasterRoomForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MasterRoomsTable::configure($table);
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
            'index' => ListMasterRooms::route('/'),
            'create' => CreateMasterRoom::route('/create'),
            'edit' => EditMasterRoom::route('/{record}/edit'),
        ];
    }
}
