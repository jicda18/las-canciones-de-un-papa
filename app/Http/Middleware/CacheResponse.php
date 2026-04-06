<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    /**
     * Handle an incoming request and cache GET public HTML responses.
     */
    public function handle(Request $request, Closure $next)
    {
        // Only cache GET requests for guests with no query string
        if (! $request->isMethod('GET') || Auth::check() || $request->getQueryString()) {
            return $next($request);
        }

        $key = 'public_response:'.sha1($request->getUri());
        $tags = ['public'];

        try {
            if (Cache::getStore() instanceof \Illuminate\Cache\TaggableStore) {
                $cached = Cache::tags($tags)->get($key);
            } else {
                $cached = Cache::get($key);
            }
        } catch (\Throwable $e) {
            $cached = null;
        }

        if ($cached) {
            // Rebuild response
            return response($cached['content'], $cached['status'])->withHeaders($cached['headers']);
        }

        $response = $next($request);

        // Only cache successful HTML responses without cookies
        if ($response instanceof Response
            && $response->getStatusCode() === 200
            && Str::contains($response->headers->get('Content-Type') ?? '', 'text/html')
            && empty($response->headers->getCookies())
        ) {
            $payload = [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => $response->headers->allPreserveCase(),
            ];

            try {
                if (Cache::getStore() instanceof \Illuminate\Cache\TaggableStore) {
                    Cache::tags($tags)->put($key, $payload, now()->addMinutes(60));
                } else {
                    Cache::put($key, $payload, now()->addMinutes(60));
                }
            } catch (\Throwable $e) {
                // ignore cache failures
            }
        }

        return $response;
    }
}
