<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PageCache
{
    /**
     * Cache public pages for faster response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only cache GET requests
        if ($request->method() !== 'GET') {
            return $next($request);
        }

        // Don't cache for authenticated users
        if ($request->user()) {
            return $next($request);
        }

        // Don't cache admin or API routes
        if ($request->is('admin/*') || $request->is('api/*')) {
            return $next($request);
        }

        // Generate cache key from URL
        $cacheKey = 'page_cache_' . md5($request->fullUrl());
        
        // Check if cached response exists
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            return response($cached['content'])
                ->header('Content-Type', $cached['content_type'])
                ->header('X-Page-Cache', 'HIT');
        }

        // Get fresh response
        $response = $next($request);

        // Only cache successful HTML responses
        if ($response->getStatusCode() === 200 && 
            str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'content_type' => $response->headers->get('Content-Type'),
            ], now()->addMinutes(10)); // Cache for 10 minutes
            
            $response->header('X-Page-Cache', 'MISS');
        }

        return $response;
    }
}
