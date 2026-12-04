<?php

namespace App\Filament\Resources\Flyers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FlyerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->maxSize(3072)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->required()
                    ->disk('public')
                    ->directory('Flyer'),
                TextInput::make('title')
                    ->maxLength(255)
                    ->default(null),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
                TextInput::make('no_urut')
                    ->required()
                    ->numeric(),
                Toggle::make('is_active')
                    ->inline()
                    ->default(true)
                    ->required(),
            ]);
    }
}
