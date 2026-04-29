<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\HttpStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExportTranslationsRequest;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Http\Resources\TranslationResource;
use App\Services\ResponseService;
use App\Services\TranslationService;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(
        private TranslationService $service
    ) {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 50);
        $cursor = $request->input('cursor'); // null for first page
        $result = $this->service->getAll($perPage,$cursor);
        return ResponseService::success(
           TranslationResource::collection($result),
            'Translations retrieved successfully',
            HttpStatusEnum::OK
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTranslationRequest $request)
    {
        $result = $this->service->create($request->validated());
        return ResponseService::success(
            new TranslationResource($result),
            'Translation has been stored successfully',
            HttpStatusEnum::CREATED
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $result = $this->service->find($id);
        return ResponseService::success(
           new TranslationResource($result),
            'Translation record has been fetched successfully',
            HttpStatusEnum::OK
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTranslationRequest $request, string $id)
    {
        $result = $this->service->update($id, $request->validated());
        return ResponseService::success(
            new TranslationResource($result),
            'Translation record has been updated successfully',
            HttpStatusEnum::OK
        );

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->service->delete($id);
        return ResponseService::success(
            [],
            'Translation record has been deleted successfully',
            HttpStatusEnum::OK
        );
    }

    public function search(Request $request)
    {
        $filters = $request->only(['key', 'content', 'tags']);
        $perPage = (int) $request->input('per_page', 50);
        $result = $this->service->search($filters, $perPage);

        return ResponseService::success(
            TranslationResource::collection($result),
            'Search results retrieved successfully',
            HttpStatusEnum::OK
        );
    }

    public function export(ExportTranslationsRequest $request)
    {
        $filters = $request->only(['key', 'content', 'tags']);
        $result = $this->service->export($filters);

        return ResponseService::success(
           TranslationResource::collection($result),
            'Translations exported successfully',
            HttpStatusEnum::OK
        );
    }
}
