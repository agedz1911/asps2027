<?php

namespace App\Filament\Resources\CategoryCommittees\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryCommitteeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('no_urut')
                    ->required()
                    ->numeric(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
