<?php

namespace Yared\ApiResponse\Helpers;

use Illuminate\Support\Str;

class ResponseFormatter
{
    public function success($data = null, $message = "Success", $code = 200)
    {
        return response()->json([
            config('api-response.success_key') => true,
            config('api-response.message_key') => $message,
            config('api-response.data_key') => $data,
            config('api-response.meta_key') => $this->meta()
        ], $code);
    }

    public function error($message = "Error", $code = 400, $errors = null)
    {
        return response()->json([
            config('api-response.success_key') => false,
            config('api-response.message_key') => $message,
            'errors' => $errors,
            config('api-response.meta_key') => $this->meta()
        ], $code);
    }

    public function paginate($paginator)
    {
        return response()->json([
            config('api-response.success_key') => true,
            config('api-response.data_key') => $paginator->items(),
            config('api-response.meta_key') => array_merge($this->meta(), [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage()
            ])
        ]);
    }

    public function meta()
    {
        return array_filter([
            'request_id' => config('api-response.request_id') ? Str::uuid()->toString() : null,
            'timestamp' => config('api-response.include_timestamp') ? now()->toIso8601String() : null
        ]);
    }
}
