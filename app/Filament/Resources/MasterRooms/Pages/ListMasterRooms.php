<?php

namespace App\Filament\Resources\MasterRooms\Pages;

use App\Filament\Resources\MasterRooms\MasterRoomResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMasterRooms extends ListRecords
{
    protected static string $resource = MasterRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
