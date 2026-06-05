<?php

namespace App\Filament\Resources\RegistrationBatchResource\Pages;

use App\Filament\Resources\RegistrationBatchResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRegistrationBatch extends CreateRecord
{
    protected static string $resource = RegistrationBatchResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Combine translation data
        $data['batch_name'] = [
            'id' => $data['batch_name'] ?? '',
            'en' => $data['batch_name_en'] ?? '',
            'ja' => $data['batch_name_ja'] ?? '',
        ];

        $data['description'] = [
            'id' => $data['description'] ?? '',
            'en' => $data['description_en'] ?? '',
            'ja' => $data['description_ja'] ?? '',
        ];

        $data['requirements'] = [
            'id' => $data['requirements'] ?? '',
            'en' => $data['requirements_en'] ?? '',
            'ja' => $data['requirements_ja'] ?? '',
        ];

        $data['document_checklist'] = [
            'id' => $data['document_checklist'] ?? '',
            'en' => $data['document_checklist_en'] ?? '',
            'ja' => $data['document_checklist_ja'] ?? '',
        ];

        // Remove individual language fields
        unset(
            $data['batch_name_en'], $data['batch_name_ja'],
            $data['description_en'], $data['description_ja'],
            $data['requirements_en'], $data['requirements_ja'],
            $data['document_checklist_en'], $data['document_checklist_ja']
        );

        return $data;
    }
}
