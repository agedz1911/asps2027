<?php

namespace App\Filament\Resources\WelcomeMessages\Pages;

use App\Filament\Resources\WelcomeMessages\WelcomeMessageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWelcomeMessage extends EditRecord
{
    protected static string $resource = WelcomeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
