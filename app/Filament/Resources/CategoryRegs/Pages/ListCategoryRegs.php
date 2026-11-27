<?php

namespace App\Filament\Resources\CategoryRegs\Pages;

use App\Filament\Resources\CategoryRegs\CategoryRegResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryRegs extends ListRecords
{
    protected static string $resource = CategoryRegResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
