<?php

namespace App\Filament\Resources\SchedulePappers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SchedulePappersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('paperCategory.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code_abstract')
                    ->searchable(),
                TextColumn::make('name_participant')
                    ->searchable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('institution')
                    ->searchable(),
                TextColumn::make('country')
                    ->searchable(),
                TextColumn::make('date_presenter')
                    ->date()
                    ->sortable(),
                TextColumn::make('time_presenter')
                    ->searchable(),
                TextColumn::make('room.name')
                    ->searchable(),
                ToggleColumn::make('is_active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ReplicateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
