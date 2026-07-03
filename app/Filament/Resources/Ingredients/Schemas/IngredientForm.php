<?php

namespace App\Filament\Resources\Ingredients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IngredientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                \Filament\Forms\Components\Select::make('unit')
                    ->options([
                        'ml' => 'ml',
                        'g' => 'g',
                        'unid' => 'unid',
                        'lata' => 'lata',
                        'garrafa' => 'garrafa',
                    ])
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('R$'),
            ]);
    }
}
