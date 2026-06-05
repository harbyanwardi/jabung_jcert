<?php

namespace App\Filament\Resources\ExamLevelResource\Pages;

use App\Filament\Resources\ExamLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExamLevel extends EditRecord
{
    protected static string $resource = ExamLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
