<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Don't track static asset requests or api routes
        if (! $request->isMethod('GET') || $request->expectsJson() || $request->is('storage/*')) {
            return $next($request);
        }

        try {
            $ip = $request->ip() ?? '127.0.0.1';
            $ua = $request->userAgent() ?? 'Unknown';
            $hash = hash('sha256', $ip.'|'.$ua);
            $today = now()->toDateString();

            SiteVisit::firstOrCreate(
                [
                    'visitor_hash' => $hash,
                    'visit_date' => $today,
                ],
                [
                    'user_id' => $request->user()?->id,
                ]
            );
        } catch (Exception $e) {
            // Silently ignore tracking errors so they don't break page load
        }

        return $next($request);
    }
}
