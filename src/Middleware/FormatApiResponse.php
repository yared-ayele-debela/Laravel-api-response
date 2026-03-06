<?php

namespace Yared\ApiResponse\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;

class FormatApiResponse
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($response instanceof JsonResponse) {
            $data = $response->getData(true);

            return response()->json([
                'success' => true,
                'data' => $data,
                'timestamp' => now()->toIso8601String()
            ], $response->status());
        }

        return $response;
    }
}
