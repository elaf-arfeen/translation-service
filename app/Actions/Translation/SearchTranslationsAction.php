<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SearchTranslationsAction
{
   public function execute(array $filters, int $perPage = 50)
    {
        $perPage = max(10, min(100, $perPage));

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

            $tags = array_filter(array_map('trim', $tags));

            $query->whereHas('tags', fn($q) => $q->whereIn('name', $tags));
        }

        return $query->cursorPaginate($perPage);
    }

}
