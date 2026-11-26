<?php

namespace App\Filament\Resources\GuidelineAbstracts\Pages;

use App\Filament\Resources\GuidelineAbstracts\GuidelineAbstractResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGuidelineAbstract extends EditRecord
{
    protected static string $resource = GuidelineAbstractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
