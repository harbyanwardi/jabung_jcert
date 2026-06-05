<?php

namespace App\Filament\Resources\IndividualRegistrationResource\Pages;

use App\Filament\Resources\IndividualRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIndividualRegistration extends EditRecord
{
    protected static string $resource = IndividualRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
