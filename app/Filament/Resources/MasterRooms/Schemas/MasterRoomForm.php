<?php

namespace App\Filament\Resources\MasterRooms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MasterRoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextArea::make('description'),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
