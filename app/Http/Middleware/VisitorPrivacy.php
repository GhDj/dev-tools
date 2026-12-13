<?php

namespace App\Http\Middleware;

use Closure;
use Ghdj\VisitorTracker\Models\Visit;
use Ghdj\VisitorTracker\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Keeps the visitor statistics within what the privacy page promises.
 */
class VisitorPrivacy
{
    public function handle(Request $request, Closure $next): Response
    {
        $cookie = config('visitor-tracker.cookie.name');

        // Safe mode does not use the one-year cookie: remove it from browsers
        // that received it before.
        if (config('visitor-tracker.privacy.gdpr_safe_mode') && $request->cookies->has($cookie)) {
            Cookie::queue(Cookie::forget($cookie));
        }

        return $next($request);
    }

    /**
     * Delete old records once a day, after a response has been sent.
     *
     * The package's visitor-tracker:prune command asks for confirmation, so it
     * cannot run unattended, and the hosting has no scheduler.
     */
    public function terminate(): void
    {
        $days = (int) config('visitor-tracker.retention.days');

        if ($days <= 0 || ! config('visitor-tracker.enabled')) {
            return;
        }

        try {
            if (Cache::add('visitor-records-pruned', true, now()->addDay())) {
                $cutoff = now()->subDays($days);

                Visit::where('created_at', '<', $cutoff)->delete();
                Visitor::where('created_at', '<', $cutoff)->whereDoesntHave('visits')->delete();
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
