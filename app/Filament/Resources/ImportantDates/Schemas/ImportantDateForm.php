<?php

namespace App\Filament\Resources\ImportantDates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ImportantDateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                DatePicker::make('date')
                    ->native(false),
                DatePicker::make('end_date')
                    ->native(false),
                TextInput::make('no_urut')
                    ->numeric(),
                Toggle::make('is_active')
                    ->default(true)
            ]);
    }
}
