<?php

namespace App\Filament\Resources\GuidelineAbstracts\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GuidelineAbstractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                Select::make('category_id')
                    ->options(function () {
                        return \App\Models\CategoryGuidelineAbstract::all()->pluck('name', 'id');
                    }),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
                TextInput::make('no_urut')
                    ->numeric(),
            ]);
    }
}
