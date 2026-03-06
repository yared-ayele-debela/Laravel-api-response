<?php

namespace Yared\ApiResponse\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler
{
    /**
     * Format exceptions as API responses.
     * Register this in your Laravel exception handler for automatic error formatting.
     */
    public static function formatException(Throwable $e, Request $request): ?JsonResponse
    {
        if (!$request->expectsJson()) {
            return null;
        }

        $code = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
        $message = config('app.debug') ? $e->getMessage() : 'An error occurred';

        Log::error($e->getMessage(), [
            'exception' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => config('app.debug') ? [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ] : null,
            'meta' => [
                'request_id' => $request->header('X-Request-ID'),
                'timestamp' => now()->toIso8601String(),
            ],
        ], $code);
    }
}
