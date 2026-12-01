<?php

namespace App\Filament\Resources\Schedules\Schemas;

use App\Models\ScheduleSession;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('session_id')
                    ->required()
                    ->options(ScheduleSession::all()->mapWithKeys(function ($session) {
                        return [$session->id => $session->title . ' - ' . \Carbon\Carbon::parse($session->date)->format('d F')];
                    }))
                    ->searchable()
                    ->label('Session')
                    ->native(false),
                TextInput::make('topic_title')
                    ->required(),
                TextInput::make('speaker')
                    ->required(),
                TextInput::make('time'),
                Select::make('faculties')
                    ->label('Panelists')
                    ->relationship('faculties', 'name')
                    ->multiple()
                    ->preload()
                    ->native(false),
                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
