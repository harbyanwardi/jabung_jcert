<?php

namespace App\Filament\Resources\ExamQuestionFormResource\Pages;

use App\Filament\Resources\ExamQuestionFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExamQuestionForm extends EditRecord
{
    protected static string $resource = ExamQuestionFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
