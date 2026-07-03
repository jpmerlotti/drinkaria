<?php

namespace App\Filament\Resources\InterestProposals\Pages;

use App\Filament\Resources\InterestProposals\InterestProposalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInterestProposals extends ListRecords
{
    protected static string $resource = InterestProposalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
