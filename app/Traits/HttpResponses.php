<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait HttpResponses
{
    protected function successHttpMessage($data, $message, $code): JsonResponse
    {
        // Check if paginated
        if ($data instanceof LengthAwarePaginator) {

            return response()->json([
                'status' => 'success',
                'message' => $message,

                'data' => $data->items(),

                'pagination' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'next_page_url' => $data->nextPageUrl(),
                    'prev_page_url' => $data->previousPageUrl(),
                ],
            ], $code);
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function errorHttpMessage($data, $code, $message = null): JsonResponse
    {
        return response()->json([
            'status' => 'failed',
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
