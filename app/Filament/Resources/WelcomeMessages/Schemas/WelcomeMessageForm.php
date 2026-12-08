<?php

namespace App\Filament\Resources\WelcomeMessages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Schema;

class WelcomeMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name'),
                TextInput::make('title'),
                TextInput::make('name2')
                    ->label('Name 2'),
                TextInput::make('title2')
                    ->label('Title 2'),
                TextInput::make('name3')
                    ->label('Name 3'),
                TextInput::make('title3')
                    ->label('Title 3'),
                TextInput::make('remark'),
                TextInput::make('no_urut')
                    ->numeric(),
                Toggle::make('is_active')
                    ->inline()
                    ->default(true),
                FileUpload::make('image')
                    ->maxSize(3072)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('welcomeMessage'),
                FileUpload::make('image2')
                    ->label('Image 2')
                    ->maxSize(3072)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('welcomeMessage'),
                    FileUpload::make('image3')
                        ->label('Image 3')
                        ->maxSize(3072)
                        ->downloadable()
                        ->reorderable()
                        ->panelLayout('grid')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('welcomeMessage'),
                MarkdownEditor::make('description')
                    ->columnSpan('full'),
            ]);
    }
}
