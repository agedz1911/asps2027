<?php

namespace App\Filament\Resources\CategoryPappers\Pages;

use App\Filament\Resources\CategoryPappers\CategoryPapperResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryPapper extends EditRecord
{
    protected static string $resource = CategoryPapperResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
