<?php

namespace App\Filament\Resources\DownloadSchedules\Pages;

use App\Filament\Resources\DownloadSchedules\DownloadScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDownloadSchedule extends EditRecord
{
    protected static string $resource = DownloadScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
