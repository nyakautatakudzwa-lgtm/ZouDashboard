<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalTokenAuth
{
    /**
     * Handle an incoming request from FastAPI microservice ingestors.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = config('services.internal_api_token', env('INTERNAL_API_TOKEN', 'secret-internal-token'));
        $token = $request->header('X-Internal-Token');

        if (!$token || $token !== $expectedToken) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized internal service request',
            ], 401);
        }

        return $next($request);
    }
}
