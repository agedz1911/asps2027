<?php

namespace App\Filament\Resources\RegInfos\Pages;

use App\Filament\Resources\RegInfos\RegInfoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRegInfo extends EditRecord
{
    protected static string $resource = RegInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
