<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class ForceHttpsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // NO REDIRECTS - only add security headers to prevent Mixed Content
        $response = $next($request);
        
        // Add security headers in production to upgrade HTTP to HTTPS
        if (env('APP_ENV') === 'production' && env('FORCE_HTTPS', false)) {
            $response->headers->set('Content-Security-Policy', 'upgrade-insecure-requests');
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
        
        return $response;
    }
}
