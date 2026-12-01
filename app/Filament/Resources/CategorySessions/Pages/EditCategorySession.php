<?php

namespace App\Filament\Resources\CategorySessions\Pages;

use App\Filament\Resources\CategorySessions\CategorySessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategorySession extends EditRecord
{
    protected static string $resource = CategorySessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
