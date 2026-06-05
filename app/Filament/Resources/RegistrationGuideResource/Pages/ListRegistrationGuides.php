<?php

namespace App\Filament\Resources\RegistrationGuideResource\Pages;

use App\Filament\Resources\RegistrationGuideResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRegistrationGuides extends ListRecords
{
    protected static string $resource = RegistrationGuideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
