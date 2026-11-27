<?php

namespace App\Filament\Resources\WelcomeMessages\Pages;

use App\Filament\Resources\WelcomeMessages\WelcomeMessageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWelcomeMessages extends ListRecords
{
    protected static string $resource = WelcomeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
