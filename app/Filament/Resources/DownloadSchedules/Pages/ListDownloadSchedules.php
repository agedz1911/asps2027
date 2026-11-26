<?php

namespace App\Filament\Resources\DownloadSchedules\Pages;

use App\Filament\Resources\DownloadSchedules\DownloadScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDownloadSchedules extends ListRecords
{
    protected static string $resource = DownloadScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
