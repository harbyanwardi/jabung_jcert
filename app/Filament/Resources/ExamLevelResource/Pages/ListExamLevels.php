<?php

namespace App\Filament\Resources\ExamLevelResource\Pages;

use App\Filament\Resources\ExamLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExamLevels extends ListRecords
{
    protected static string $resource = ExamLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
