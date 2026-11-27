<?php

namespace App\Filament\Resources\SchedulePappers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SchedulePapperForm
{
    public static function configure(Schema $schema): Schema
    {
        $countries = countries();
        return $schema
            ->components([
                Select::make('category_id')
                    ->native(false)
                    ->required()
                    ->relationship('paperCategory', 'name'),
                TextInput::make('code_abstract')
                    ->required(),
                TextInput::make('name_participant')
                    ->required(),
                Textarea::make('title'),
                TextInput::make('institution'),
                Select::make('country')
                    ->options(collect($countries)->mapWithKeys(function ($country) {
                        return [$country['name'] => $country['name']];
                    })->all())
                    ->searchable()
                    ->required(),
                DatePicker::make('date_presenter')
                    ->native(false),
                TextInput::make('time_presenter'),
                Select::make('room_id')
                    ->relationship('room', 'name'),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
