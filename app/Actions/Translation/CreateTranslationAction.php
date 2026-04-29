<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class CreateTranslationAction
{
    public function execute(array $data)
    {
        Cache::forget('translations_all');
        $translation = Translation::create($data);

        if (!empty($data['tags'])) {
            $translation->tags()->sync($data['tags']);
        }

        return $translation->load('tags');
    }
}