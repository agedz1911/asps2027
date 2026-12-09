<?php

namespace App\Filament\Resources\Accommodations\Tables;

use App\Models\Accommodation;

use Filament\Tables\Columns\ToggleColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AccommodationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hotel_name')
                    ->description(fn(Accommodation $record): string => 'Rating: ' .  $record->hotel_star)
                    ->searchable(),
                ImageColumn::make('image')
                    ->storage('public'),
                TextColumn::make('distance'),
                TextColumn::make('idr_price')
                    ->sortable()
                    ->money('IDR')
                    ->label('Price'),
                TextColumn::make('usd_price')
                    ->sortable()
                    ->money('USD')
                    ->label('Price'),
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
