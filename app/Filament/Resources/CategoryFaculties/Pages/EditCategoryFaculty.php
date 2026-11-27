<?php

namespace App\Filament\Resources\CategoryFaculties\Pages;

use App\Filament\Resources\CategoryFaculties\CategoryFacultyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryFaculty extends EditRecord
{
    protected static string $resource = CategoryFacultyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
