<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ApiMiddleware
 *
 * Enforces JSON Accept header, adds API versioning headers,
 * and attaches CORS headers for public API routes.
 */
class ApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Force JSON responses for API routes
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        // API response headers
        $response->headers->set('X-API-Version', '1.0');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        return $response;
    }
}
