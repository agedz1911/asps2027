<?php

namespace App\Filament\Resources\ScheduleSessions\Pages;

use App\Filament\Resources\ScheduleSessions\ScheduleSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListScheduleSessions extends ListRecords
{
    protected static string $resource = ScheduleSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
