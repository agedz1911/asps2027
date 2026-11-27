<?php

namespace App\Filament\Resources\CategorySponsors\Pages;

use App\Filament\Resources\CategorySponsors\CategorySponsorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategorySponsors extends ListRecords
{
    protected static string $resource = CategorySponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
