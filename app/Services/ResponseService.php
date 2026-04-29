<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Enums\HttpStatusEnum;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\CursorPaginator;

class ResponseService
{
    /**
     * Standard success response
     */
    public static function success(
        mixed $data = [],
        string $message = 'Success',
        int|HttpStatusEnum $status = HttpStatusEnum::OK
    ): JsonResponse {

        // Convert enum to int if needed
        $code = $status instanceof HttpStatusEnum ? $status->value : $status;

        $pagination = null;
        // Detect if data is paginated
        if ($data instanceof LengthAwarePaginator) {
            $pagination = [
                'total' => $data->total(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
            ];
            $data = $data->items();
        } elseif ($data instanceof ResourceCollection && $data->resource instanceof LengthAwarePaginator) {

            $paginator = $data->resource;

            $pagination = [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ];

            $data = $data->collection;
        } elseif ($data instanceof ResourceCollection && $data->resource  instanceof CursorPaginator) {

            $pagination = [
                'per_page' => $data->perPage(),
                'next_cursor' => optional($data->nextCursor())->encode(),
                'prev_cursor' => optional($data->previousCursor())->encode(),
                'has_more' => $data->hasMorePages(),
            ];

            $data = $data->items();

        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => $pagination,
            'code' => $code
        ], $code);
    }

    /**
     * Standard error response
     */
    public static function error(
        string $message = 'Error',
        ?array $errors = null,
        int|HttpStatusEnum $status = HttpStatusEnum::BAD_REQUEST
    ): JsonResponse {
        $code = $status instanceof HttpStatusEnum ? $status->value : $status;

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'code' => $code
        ], $code);
    }

}
