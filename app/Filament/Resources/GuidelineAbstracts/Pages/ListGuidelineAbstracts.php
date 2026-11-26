<?php

namespace App\Filament\Resources\GuidelineAbstracts\Pages;

use App\Filament\Resources\GuidelineAbstracts\GuidelineAbstractResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGuidelineAbstracts extends ListRecords
{
    protected static string $resource = GuidelineAbstractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
