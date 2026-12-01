<?php

namespace App\Filament\Resources\CategorySessions\Pages;

use App\Filament\Resources\CategorySessions\CategorySessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategorySessions extends ListRecords
{
    protected static string $resource = CategorySessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
