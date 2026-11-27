<?php

namespace App\Filament\Resources\CategoryRegs\Pages;

use App\Filament\Resources\CategoryRegs\CategoryRegResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryReg extends EditRecord
{
    protected static string $resource = CategoryRegResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
