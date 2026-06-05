<?php

namespace App\Filament\Resources\IndividualRegistrationResource\Pages;

use App\Filament\Resources\IndividualRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIndividualRegistrations extends ListRecords
{
    protected static string $resource = IndividualRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
