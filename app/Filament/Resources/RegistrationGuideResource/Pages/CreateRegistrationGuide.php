<?php

namespace App\Filament\Resources\RegistrationGuideResource\Pages;

use App\Filament\Resources\RegistrationGuideResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRegistrationGuide extends CreateRecord
{
    protected static string $resource = RegistrationGuideResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Combine translation data
        $data['title'] = [
            'id' => $data['title'] ?? '',
            'en' => $data['title_en'] ?? '',
            'ja' => $data['title_ja'] ?? '',
        ];

        $data['description'] = [
            'id' => $data['description'] ?? '',
            'en' => $data['description_en'] ?? '',
            'ja' => $data['description_ja'] ?? '',
        ];

        $data['instructions'] = [
            'id' => $data['instructions'] ?? '',
            'en' => $data['instructions_en'] ?? '',
            'ja' => $data['instructions_ja'] ?? '',
        ];

        // Remove individual language fields
        unset($data['title_en'], $data['title_ja'], $data['description_en'], $data['description_ja'], $data['instructions_en'], $data['instructions_ja']);

        return $data;
    }
}
