<?php

namespace App\Filament\Resources\Guests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GuestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->relationship('event', 'title')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('snack_suggestion')
                    ->columnSpanFull(),
                \Filament\Forms\Components\CheckboxList::make('drinks')
                    ->relationship('drinks', 'name')
                    ->columns(2)
                    ->gridDirection('vertical'),
            ]);
    }
}
