<?php

namespace App\Filament\Resources\Drinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DrinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('profile'),
                \Filament\Forms\Components\ColorPicker::make('color_theme'),
                \Filament\Schemas\Components\Section::make('Ingredientes')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('ingredients')
                            ->relationship('ingredients')
                            ->schema([
                                \Filament\Forms\Components\Select::make('ingredient_id')
                                    ->relationship('ingredients', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                \Filament\Forms\Components\TextInput::make('amount')
                                    ->required()
                                    ->numeric(),
                            ])
                            ->columns(2)
                    ])
            ]);
    }
}
