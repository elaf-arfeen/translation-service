<?php

namespace App\Actions\Translation;

use App\Models\Translation;

class FindTranslationAction
{
    public function execute(int $id)
    {
        return Translation::with('tags')->findOrFail($id);
    }
}