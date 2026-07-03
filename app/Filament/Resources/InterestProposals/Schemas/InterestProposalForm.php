<?php

namespace App\Filament\Resources\InterestProposals\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class InterestProposalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required(),
                TextInput::make('email')
                    ->label('E-mail')
                    ->email(),
                TextInput::make('phone')
                    ->label('Telefone/WhatsApp'),
                TagsInput::make('voted_dates')
                    ->label('Datas Votadas')
                    ->placeholder('Adicione datas...'),
                Toggle::make('offers_hosting')
                    ->label('Oferece Casa')
                    ->live(),
                Textarea::make('hosting_address')
                    ->label('Endereço da Casa')
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('offers_hosting')),
                TextInput::make('hosting_capacity')
                    ->label('Capacidade da Casa')
                    ->numeric()
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('offers_hosting')),
                Toggle::make('is_event_request')
                    ->label('Solicitou Evento Privado')
                    ->live(),
                DatePicker::make('requested_event_date')
                    ->label('Data Solicitada')
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('is_event_request')),
                Textarea::make('requested_event_details')
                    ->label('Detalhes do Evento')
                    ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('is_event_request')),
            ]);
    }
}

