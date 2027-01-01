<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSensitiveCaching
{
    /** Repository visibility and identity may change between requests. */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        return self::apply($request, $response);
    }

    /** Apply to normal and error responses, including anonymously readable repositories. */
    public static function apply(Request $request, Response $response): Response
    {
        if ($request->is('api/v1/*') || preg_match('~^[^/]+/[^/]+\.git/(?:info/refs|git-upload-pack|git-receive-pack)$~', $request->path())) {
            $response->headers->removeCacheControlDirective('public');
            $response->headers->addCacheControlDirective('private');
            $response->headers->addCacheControlDirective('no-store');
        }

        return $response;
    }
}
