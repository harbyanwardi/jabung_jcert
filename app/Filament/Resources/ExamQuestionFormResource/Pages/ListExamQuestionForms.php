<?php

namespace App\Filament\Resources\ExamQuestionFormResource\Pages;

use App\Filament\Resources\ExamQuestionFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExamQuestionForms extends ListRecords
{
    protected static string $resource = ExamQuestionFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
