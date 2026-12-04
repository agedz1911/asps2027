<?php

namespace App\Filament\Resources\Accommodations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class AccommodationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('hotel_name'),
                TextInput::make('distance'),
                TextInput::make('direction')
                    ->url()
                    ->label('Direction URL'),
                TextInput::make('hotel_star')
                    ->numeric(),
                TextInput::make('idr_price')
                    ->numeric()
                    ->inputMode('decimal'),
                TextInput::make('usd_price')
                    ->numeric()
                    ->inputMode('decimal'),
                TextInput::make('url')
                    ->url(),
                TextInput::make('tag'),
                FileUpload::make('image')
                    ->label('Images')
                    ->helperText(new HtmlString('<small style="color:red; "><sup>*</sup><i>Max 3Mb</i></small>'))
                    ->required()
                    ->maxSize(2048)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('accommodation'),
                TextInput::make('no_urut')
                    ->numeric(),
                Toggle::make('is_active')
                    ->inline()
                    ->default(true),
            ]);
    }
}
