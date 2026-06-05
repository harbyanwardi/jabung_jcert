<?php

namespace App\Filament\Resources\ExamLocationRoomResource\Pages;

use App\Filament\Resources\ExamLocationRoomResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExamLocationRooms extends ListRecords
{
    protected static string $resource = ExamLocationRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
