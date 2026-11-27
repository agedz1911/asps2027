<?php

namespace App\Filament\Resources\CategoryCommittees\Pages;

use App\Filament\Resources\CategoryCommittees\CategoryCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryCommittee extends EditRecord
{
    protected static string $resource = CategoryCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
