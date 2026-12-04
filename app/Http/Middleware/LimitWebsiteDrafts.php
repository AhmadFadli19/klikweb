<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class LimitWebsiteDrafts
{
    public function handle(Request $request, Closure $next)
    {
        $maxBytes = $request->routeIs('builder.publish') ? 1048576 : ($request->routeIs('builder.import') ? 131072 : 32768);
        if ((int) $request->server('CONTENT_LENGTH', 0) > $maxBytes || strlen($request->getContent()) > $maxBytes || count($request->allFiles()) > 0) {
            return response()->json(['message' => 'Informasi terlalu besar. Gunakan teks singkat tanpa file.'], 413);
        }
        $limits = [];
        foreach (['ip' => $request->ip(), 'session' => $request->session()->getId()] as $kind => $identifier) {
            foreach (['minute' => [3, 60], 'hour' => [20, 3600]] as $window => [$max, $seconds]) {
                $key = 'website-drafts:'.$kind.':'.hash('sha256', $identifier ?? '').':'.$window;
                $limits[] = [$key, $max, $seconds];
            }
        }
        $wait = 0;
        foreach ($limits as [$key, $max]) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                $wait = max($wait, RateLimiter::availableIn($key));
            }
        }
        if ($wait > 0) {
            return response()->json(['message' => "Batas pembuatan draft tercapai. Coba lagi dalam {$wait} detik.", 'retry_after' => $wait], 429)->header('Retry-After', $wait);
        }
        foreach ($limits as [$key, $max, $seconds]) {
            RateLimiter::hit($key, $seconds);
        }

        return $next($request);
    }
}
