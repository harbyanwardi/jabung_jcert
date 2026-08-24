<?php

namespace App\Models\Traits;

use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\Log;

trait AutoTranslates
{
    /**
     * Boot the trait.
     */
    public static function bootAutoTranslates()
    {
        static::saving(function ($model) {
            if (!property_exists($model, 'translatable')) {
                return;
            }

            $localesToTranslate = ['en', 'ja'];
            $baseLocale = 'id';

            foreach ($model->translatable as $field) {
                // Get current translations for the field
                $translations = $model->getTranslations($field);

                // If base locale 'id' has a non-empty value
                if (!empty($translations[$baseLocale])) {
                    $baseText = $translations[$baseLocale];

                    foreach ($localesToTranslate as $locale) {
                        // If target locale is missing or empty, translate it
                        if (empty($translations[$locale])) {
                            try {
                                $tr = new GoogleTranslate();
                                $tr->setSource($baseLocale);
                                $tr->setTarget($locale);
                                
                                $translatedText = $tr->translate($baseText);
                                $model->setTranslation($field, $locale, $translatedText);
                            } catch (\Exception $e) {
                                Log::error("Translation failed for model " . get_class($model) . " field {$field} to {$locale}: " . $e->getMessage());
                            }
                        }
                    }
                }
            }
        });
    }
}
