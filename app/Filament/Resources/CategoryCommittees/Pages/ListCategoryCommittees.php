<?php

namespace App\Filament\Resources\CategoryCommittees\Pages;

use App\Filament\Resources\CategoryCommittees\CategoryCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryCommittees extends ListRecords
{
    protected static string $resource = CategoryCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
