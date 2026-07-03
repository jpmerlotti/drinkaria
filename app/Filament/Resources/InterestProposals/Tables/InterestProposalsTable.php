<?php

namespace App\Filament\Resources\InterestProposals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InterestProposalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Telefone/WhatsApp'),
                TextColumn::make('voted_dates')
                    ->label('Datas Votadas')
                    ->badge(),
                IconColumn::make('offers_hosting')
                    ->label('Oferece Casa')
                    ->boolean()
                    ->sortable(),
                IconColumn::make('is_event_request')
                    ->label('Solicitação Evento')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('requested_event_date')
                    ->label('Data Solicitada')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Data de Cadastro')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

