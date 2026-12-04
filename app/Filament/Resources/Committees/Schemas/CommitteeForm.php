<?php

namespace App\Filament\Resources\Committees\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CommitteeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('title'),
                Select::make('category_committee_id')
                    ->required()
                    ->label('Category')
                    ->options(function () {
                        return \App\Models\CategoryCommittee::all()->pluck('name', 'id');
                    }),
                FileUpload::make('image')
                    ->maxSize(3072)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('Committee'),
                TextInput::make('no_urut')
                    ->required()
                    ->numeric(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
