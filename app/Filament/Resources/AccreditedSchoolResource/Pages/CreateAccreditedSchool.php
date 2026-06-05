<?php

namespace App\Filament\Resources\AccreditedSchoolResource\Pages;

use App\Filament\Resources\AccreditedSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAccreditedSchool extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = AccreditedSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
