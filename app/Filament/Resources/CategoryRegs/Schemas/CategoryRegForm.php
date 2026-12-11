<?php

namespace App\Filament\Resources\CategoryRegs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryRegForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category_registration')
                    ->required(),
                TextInput::make('wilayah_registration')
                    ->required(),
                TextInput::make('currency')
                    ->nullable(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
