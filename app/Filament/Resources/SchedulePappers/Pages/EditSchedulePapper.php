<?php

namespace App\Filament\Resources\SchedulePappers\Pages;

use App\Filament\Resources\SchedulePappers\SchedulePapperResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchedulePapper extends EditRecord
{
    protected static string $resource = SchedulePapperResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
