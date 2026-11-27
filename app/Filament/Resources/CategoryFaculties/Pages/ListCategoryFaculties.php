<?php

namespace App\Filament\Resources\CategoryFaculties\Pages;

use App\Filament\Resources\CategoryFaculties\CategoryFacultyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryFaculties extends ListRecords
{
    protected static string $resource = CategoryFacultyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
