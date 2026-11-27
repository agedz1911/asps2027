<?php

namespace App\Filament\Resources\Topics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category')
                    ->required(),
                TextInput::make('name'),
                TextInput::make('sub_name'),
                TextInput::make('no_urut')
                    ->numeric(),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
