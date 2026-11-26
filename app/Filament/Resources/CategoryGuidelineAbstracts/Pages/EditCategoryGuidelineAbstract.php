<?php

namespace App\Filament\Resources\CategoryGuidelineAbstracts\Pages;

use App\Filament\Resources\CategoryGuidelineAbstracts\CategoryGuidelineAbstractResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryGuidelineAbstract extends EditRecord
{
    protected static string $resource = CategoryGuidelineAbstractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
