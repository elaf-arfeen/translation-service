<?php

namespace App\Actions\Translation;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

class GetAllTranslationsAction
{
    public function execute(int $perPage, ?string $cursor = null): CursorPaginator
    {
        DB::listen(function ($query) {
            logger()->info('LIVE_QUERY', [
                'sql' => $query->sql,
                'time_ms' => round($query->time, 2),
                'bindings' => $query->bindings,
            ]);
        });
        $cacheKey = "translations:per_page:{$perPage}:cursor:" . ($cursor ?? 'null');

        $start = microtime(true);

        $result = Cache::remember($cacheKey, 60, function () use ($perPage, $cursor) {

            return Translation::query()
                ->select(['id', 'content', 'key'])
                ->cursorPaginate($perPage, ['*'], 'cursor', $cursor);
        });

        logger()->info('translations_query_time_ms', [
            'ms' => (microtime(true) - $start) * 1000,
        ]);

        return $result;
    }
}
