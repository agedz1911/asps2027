<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Models\CategoryReg;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->options(fn() => CategoryReg::query()
                        ->get(['id', 'category_registration', 'wilayah_registration'])
                        ->mapWithKeys(fn(CategoryReg $category): array => [
                            $category->id => "{$category->category_registration} - {$category->wilayah_registration}",
                        ]))
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('subtitle'),
                TextInput::make('early_bird_reg')
                    ->numeric(),
                DatePicker::make('date_early_bird')
                    ->native(false),
                TextInput::make('normal_reg')
                    ->numeric(),
                DatePicker::make('date_normal_reg')
                    ->native(false),
                TextInput::make('onsite_reg')
                    ->numeric(),
                DatePicker::make('date_onsite')
                    ->native(false),
                TextInput::make('url'),
                Toggle::make('is_Active')
                    ->default(true),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
