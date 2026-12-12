<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HoldSelfService
{
    public function handle(Request $request, Closure $next)
    {
        if (config('website-builder.self_service_enabled')) {
            return $next($request);
        }

        if ($request->isMethod('GET')) {
            return redirect('/#contact');
        }

        return response()->json(['message' => 'Pembuatan website mandiri sedang dijeda. Hubungi tim KlikWeb untuk konsultasi.'], 503);
    }
}
