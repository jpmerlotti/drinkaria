<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('time')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                Toggle::make('is_active')
                    ->label('RSVP Ativo')
                    ->required(),
                Toggle::make('is_finished')
                    ->label('Evento Encerrado')
                    ->required(),
                TextInput::make('total_cost')
                    ->label('Custo Total')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('R$'),
                TextInput::make('pix_key')
                    ->label('Chave Pix'),
                TextInput::make('pix_name')
                    ->label('Nome no Pix'),
            ]);
    }
}
