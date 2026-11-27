<?php

namespace App\Filament\Resources\WelcomeMessages;

use App\Filament\Resources\WelcomeMessages\Pages\CreateWelcomeMessage;
use App\Filament\Resources\WelcomeMessages\Pages\EditWelcomeMessage;
use App\Filament\Resources\WelcomeMessages\Pages\ListWelcomeMessages;
use App\Filament\Resources\WelcomeMessages\Schemas\WelcomeMessageForm;
use App\Filament\Resources\WelcomeMessages\Tables\WelcomeMessagesTable;
use App\Models\WelcomeMessage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WelcomeMessageResource extends Resource
{
    protected static ?string $model = WelcomeMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChatBubbleLeftRight;
    // protected static string | UnitEnum | null $navigationGroup = 'Section';
    // protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return WelcomeMessageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WelcomeMessagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWelcomeMessages::route('/'),
            'create' => CreateWelcomeMessage::route('/create'),
            'edit' => EditWelcomeMessage::route('/{record}/edit'),
        ];
    }
}
