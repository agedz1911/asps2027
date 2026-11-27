<?php

namespace App\Filament\Resources\CategoryPappers\Pages;

use App\Filament\Resources\CategoryPappers\CategoryPapperResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryPappers extends ListRecords
{
    protected static string $resource = CategoryPapperResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
