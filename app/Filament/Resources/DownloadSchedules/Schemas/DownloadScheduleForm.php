<?php

namespace App\Filament\Resources\DownloadSchedules\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DownloadScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('atglance')
                    ->disk('public')
                    ->maxSize(5120)
                    ->downloadable()
                    ->reorderable()
                    ->preserveFilenames()
                    ->disk('public')
                    ->directory('DownloadSchedules'),
                FileUpload::make('schedule')
                    ->disk('public')
                    ->maxSize(5120)
                    ->downloadable()
                    ->reorderable()
                    ->preserveFilenames()
                    ->disk('public')
                    ->directory('DownloadSchedules'),
            ]);
    }
}
