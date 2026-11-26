<?php

namespace App\Filament\Resources\CategoryGuidelineAbstracts\Pages;

use App\Filament\Resources\CategoryGuidelineAbstracts\CategoryGuidelineAbstractResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryGuidelineAbstracts extends ListRecords
{
    protected static string $resource = CategoryGuidelineAbstractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
