<?php

namespace App\Filament\Resources\SchedulePappers\Pages;

use App\Filament\Resources\SchedulePappers\SchedulePapperResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchedulePappers extends ListRecords
{
    protected static string $resource = SchedulePapperResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
