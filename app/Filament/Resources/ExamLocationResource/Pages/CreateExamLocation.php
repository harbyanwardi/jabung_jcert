<?php

namespace App\Filament\Resources\ExamLocationResource\Pages;

use App\Filament\Resources\ExamLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExamLocation extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = ExamLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
