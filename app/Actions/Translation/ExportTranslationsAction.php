<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Collection;

class ExportTranslationsAction
{
    public function execute(array $filters = [])
    {
        $query = Translation::query()
            ->select(['id', 'key', 'content'])
            ->with(['tags:id,name']);

        if (!empty($filters['key'])) {
            $query->where('key', trim($filters['key']));
        }

        if (!empty($filters['content'])) {
            $query->whereRaw(
                "MATCH(content) AGAINST(? IN BOOLEAN MODE)",
                [trim($filters['content'])]
            );
        }

        if (!empty($filters['tags'])) {
            $tags = is_array($filters['tags'])
                ? $filters['tags']
                : explode(',', $filters['tags']);

            $query->whereHas('tags', fn ($q) => $q->whereIn('name', $tags));
        }

        return $query->cursor(); // streams row by row, never loads all into memory
    }
}
