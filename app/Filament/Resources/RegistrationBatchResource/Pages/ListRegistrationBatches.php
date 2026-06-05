<?php

namespace App\Filament\Resources\RegistrationBatchResource\Pages;

use App\Filament\Resources\RegistrationBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRegistrationBatches extends ListRecords
{
    protected static string $resource = RegistrationBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
