<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerifyApiVersion
{
    public function handle(Request $request, Closure $next): JsonResponse|\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
    {
        $expectedVersion = config('app.api_version', 'v1');
        $requestedVersion = $request->route('version');

        if ($requestedVersion !== $expectedVersion) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unsupported API version.',
            ], 404);
        }

        $request->attributes->set('api_version', $requestedVersion);

        return $next($request);
    }
}

