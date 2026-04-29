<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class UpdateTranslationAction
{
    public function execute(int $id, array $data)
    {
        Cache::forget('translations_all');
        $translation = Translation::findOrFail($id);

        $translation->update($data);

        if (isset($data['tags'])) {
            $translation->tags()->sync($data['tags']);
        }

        return $translation->load('tags');
    }
}