<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PreventRequestLoopMiddleware
{
    /**
     * Handle an incoming request to prevent redirect loops
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();
        $url = $request->fullUrl();
        $cacheKey = "request_loop_{$ip}_" . md5($url);
        
        // Get current request count for this IP+URL in last minute
        $requestCount = Cache::get($cacheKey, 0);
        
        // If more than 10 requests to same URL in 1 minute, block
        if ($requestCount > 10) {
            Log::warning('Potential request loop detected', [
                'ip' => $ip,
                'url' => $url,
                'count' => $requestCount,
                'user_agent' => $request->userAgent()
            ]);
            
            // Return simple error page to break loop
            return response('Request loop detected. Please wait 1 minute.', 429);
        }
        
        // Increment counter
        Cache::put($cacheKey, $requestCount + 1, 60); // 60 seconds
        
        return $next($request);
    }
}
