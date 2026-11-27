<?php

namespace App\Filament\Resources\MasterRooms\Pages;

use App\Filament\Resources\MasterRooms\MasterRoomResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMasterRoom extends EditRecord
{
    protected static string $resource = MasterRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
