<?php

namespace App\Filament\Resources\InterestProposals;

use App\Filament\Resources\InterestProposals\Pages\CreateInterestProposal;
use App\Filament\Resources\InterestProposals\Pages\EditInterestProposal;
use App\Filament\Resources\InterestProposals\Pages\ListInterestProposals;
use App\Filament\Resources\InterestProposals\Schemas\InterestProposalForm;
use App\Filament\Resources\InterestProposals\Tables\InterestProposalsTable;
use App\Models\InterestProposal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InterestProposalResource extends Resource
{
    protected static ?string $model = InterestProposal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $modelLabel = 'Intenção de Evento';

    protected static ?string $pluralModelLabel = 'Intenções de Eventos';

    public static function form(Schema $schema): Schema
    {
        return InterestProposalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InterestProposalsTable::configure($table);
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
            'index' => ListInterestProposals::route('/'),
            'create' => CreateInterestProposal::route('/create'),
            'edit' => EditInterestProposal::route('/{record}/edit'),
        ];
    }
}
