<?php

namespace App\Filament\Resources\RegistrationGuideResource\Pages;

use App\Filament\Resources\RegistrationGuideResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRegistrationGuide extends EditRecord
{
    protected static string $resource = RegistrationGuideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Extract translations for form fields
        $data['title'] = $data['title']['id'] ?? '';
        $data['title_en'] = $data['title']['en'] ?? '';
        $data['title_ja'] = $data['title']['ja'] ?? '';

        $data['description'] = $data['description']['id'] ?? '';
        $data['description_en'] = $data['description']['en'] ?? '';
        $data['description_ja'] = $data['description']['ja'] ?? '';

        $data['instructions'] = $data['instructions']['id'] ?? '';
        $data['instructions_en'] = $data['instructions']['en'] ?? '';
        $data['instructions_ja'] = $data['instructions']['ja'] ?? '';

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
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
