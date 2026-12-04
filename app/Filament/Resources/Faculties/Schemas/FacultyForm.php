<?php

namespace App\Filament\Resources\Faculties\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FacultyForm
{
    public static function configure(Schema $schema): Schema
    {
        $countries = countries();

        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('country')
                    ->options(collect($countries)->mapWithKeys(function ($country) {
                        return [$country['name'] => $country['name']];
                    })->all())
                    ->searchable(),
                Select::make('categoryFaculties')
                    ->relationship('categoryFaculties', titleAttribute: 'name')
                    ->preload()
                    ->multiple(),
                FileUpload::make('image')
                    ->maxSize(3072)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('Faculty'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('no_urut')
                    ->numeric(),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }
}
