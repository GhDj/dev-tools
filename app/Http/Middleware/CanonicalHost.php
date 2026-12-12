<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gives every page one address: https://{canonical host}/path.
 *
 * The same page used to be reachable over http, on www. and under /public,
 * each with its own canonical tag. Other hosts (localhost, forks) are untouched.
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonical = config('app.canonical_host', 'dev-tools.online');
        $host = $request->getHost();

        if ($host === 'www.' . $canonical && $request->isMethodSafe()) {
            return redirect()->away('https://' . $canonical . $request->getRequestUri(), 301);
        }

        // http -> https is left to Cloudflare: PHP cannot reliably see the
        // visitor's scheme behind the proxy, so redirecting here could loop.
        if ($host === $canonical) {
            URL::forceRootUrl('https://' . $canonical);
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
