<?php

namespace App\Filament\Resources\ExamLocationRoomResource\Pages;

use App\Filament\Resources\ExamLocationRoomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExamLocationRoom extends EditRecord
{
    protected static string $resource = ExamLocationRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
