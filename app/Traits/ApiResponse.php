<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

trait ApiResponse
{
    /**
     * Format respons sukses standar.
     */
    protected function success(mixed $data = null, array $meta = [], int $status = 200): JsonResponse
    {
        // Jika data adalah Paginator, ekstrak meta-nya secara otomatis
        if ($data instanceof AbstractPaginator) {
            $meta = array_merge([
                'page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
            ], $meta);
            $data = $data->items();
        }

        // Konversi Resource jika yang dikirim adalah JsonResource
        if ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            $data = $data->resolve();
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => array_merge([
                'request_id' => request()->header('X-Request-Id', uniqid('req_')),
            ], $meta),
        ], $status);
    }

    /**
     * Format respons error standar.
     */
    protected function error(string $code, string $message, array $details = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $details,
            ],
            'meta' => [
                'request_id' => request()->header('X-Request-Id', uniqid('req_')),
            ],
        ], $status);
    }
}