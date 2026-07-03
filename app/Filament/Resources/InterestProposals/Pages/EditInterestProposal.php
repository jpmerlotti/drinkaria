<?php

namespace App\Filament\Resources\InterestProposals\Pages;

use App\Filament\Resources\InterestProposals\InterestProposalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInterestProposal extends EditRecord
{
    protected static string $resource = InterestProposalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
