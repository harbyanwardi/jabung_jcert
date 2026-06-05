<?php

namespace App\Filament\Resources\AccreditedSchoolResource\Pages;

use App\Filament\Resources\AccreditedSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAccreditedSchool extends EditRecord
{
    use EditRecord\Concerns\Translatable;

    protected static string $resource = AccreditedSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\LocaleSwitcher::make(),
        ];
    }
}
