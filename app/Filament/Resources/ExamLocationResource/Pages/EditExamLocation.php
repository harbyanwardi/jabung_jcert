<?php

namespace App\Filament\Resources\ExamLocationResource\Pages;

use App\Filament\Resources\ExamLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExamLocation extends EditRecord
{
    use EditRecord\Concerns\Translatable;

    protected static string $resource = ExamLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
