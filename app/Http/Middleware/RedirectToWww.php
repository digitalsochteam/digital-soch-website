<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serve the site only on https://www.digitalsochmedia.com.
 * Requests to the bare domain get a permanent (301) redirect to the same page on www,
 * keeping the path and query string. Other hosts (localhost, staging) are left alone.
 */
class RedirectToWww
{
    private const BARE_HOST = 'digitalsochmedia.com';
    private const CANONICAL = 'https://www.digitalsochmedia.com';

    public function handle(Request $request, Closure $next): Response
    {
        if (strtolower($request->getHost()) === self::BARE_HOST) {
            return redirect()->away(self::CANONICAL . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
