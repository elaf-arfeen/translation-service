<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class DeleteTranslationAction
{
    public function execute(int $id)
    {
        Cache::forget('translations_all');
        $translation = Translation::findOrFail($id);
        $translation->delete();

        return true;
    }
}