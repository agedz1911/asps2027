<?php

namespace App\Filament\Resources\RegInfos\Pages;

use App\Filament\Resources\RegInfos\RegInfoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRegInfos extends ListRecords
{
    protected static string $resource = RegInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
