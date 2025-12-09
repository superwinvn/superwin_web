<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

class DebugUrlMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Force HTTPS for all URLs
        URL::forceScheme('https');
        URL::forceRootUrl('https://superwin.vn');
        
        // Log current URL settings
        Log::info('URL Debug', [
            'app_url' => config('app.url'),
            'request_url' => $request->url(),
            'request_secure' => $request->secure(),
            'forced_root' => URL::getRootUrl(),
        ]);

        return $next($request);
    }
}
