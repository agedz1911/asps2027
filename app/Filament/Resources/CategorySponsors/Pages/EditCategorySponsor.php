<?php

namespace App\Filament\Resources\CategorySponsors\Pages;

use App\Filament\Resources\CategorySponsors\CategorySponsorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategorySponsor extends EditRecord
{
    protected static string $resource = CategorySponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
