<?php

namespace App\Filament\Resources\RegInfos\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RegInfoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title'),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
                TextInput::make('no_urut')
                    ->integer(),
                Toggle::make('is_active')
                    ->inline()
                    ->default(true),
            ]);
    }
}
