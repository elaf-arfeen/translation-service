<?php

namespace App\Services;

use App\Actions\Translation\CreateTranslationAction;
use App\Actions\Translation\UpdateTranslationAction;
use App\Actions\Translation\DeleteTranslationAction;
use App\Actions\Translation\GetAllTranslationsAction;
use App\Actions\Translation\FindTranslationAction;
use App\Actions\Translation\SearchTranslationsAction;
use App\Actions\Translation\ExportTranslationsAction;
use App\Models\Translation;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    public function __construct(
        private CreateTranslationAction $create,
        private UpdateTranslationAction $update,
        private DeleteTranslationAction $delete,
        private GetAllTranslationsAction $getAll,
        private FindTranslationAction $find,
        private SearchTranslationsAction $search,
        private ExportTranslationsAction $export
    ) {
    }

    public function getAll(int $perPage, ?string $cursor = null): CursorPaginator
    {
        return $this->getAll->execute($perPage, $cursor);
    }

    public function create(array $data)
    {
        return $this->create->execute($data);
    }

    public function find(string $id)
    {
        return $this->find->execute($id);
    }

    public function update(string $id, array $data)
    {
        return $this->update->execute($id, $data);
    }

    public function delete(string $id)
    {
        return $this->delete->execute($id);
    }

    public function search(array $filters,int $perPage)
    {
        return $this->search->execute($filters,$perPage);
    }

    public function export(mixed $filters)
    {
        return $this->export->execute($filters = []);
    }
}
