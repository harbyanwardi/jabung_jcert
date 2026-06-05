<?php

namespace App\Filament\Resources\AccreditedSchoolResource\Pages;

use App\Filament\Resources\AccreditedSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccreditedSchools extends ListRecords
{
    use ListRecords\Concerns\Translatable;

    protected static string $resource = AccreditedSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\LocaleSwitcher::make(),
        ];
    }
}
