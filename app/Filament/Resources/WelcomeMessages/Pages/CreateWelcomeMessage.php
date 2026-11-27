<?php

namespace App\Filament\Resources\WelcomeMessages\Pages;

use App\Filament\Resources\WelcomeMessages\WelcomeMessageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWelcomeMessage extends CreateRecord
{
    protected static string $resource = WelcomeMessageResource::class;
}
