<?php

if (!function_exists('secure_asset')) {
    /**
     * Generate a secure asset URL for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function secure_asset($path, $secure = null)
    {
        if (env('APP_ENV') === 'production' || env('FORCE_HTTPS', false)) {
            return asset($path, true); // Force HTTPS
        }
        
        return asset($path, $secure);
    }
}

if (!function_exists('secure_url')) {
    /**
     * Generate a secure URL to a named route.
     *
     * @param  string  $name
     * @param  mixed   $parameters
     * @param  bool    $absolute
     * @return string
     */
    function secure_url($name, $parameters = [], $absolute = true)
    {
        if (env('APP_ENV') === 'production' || env('FORCE_HTTPS', false)) {
            return url($name, $parameters, true); // Force HTTPS
        }
        
        return url($name, $parameters, $absolute);
    }
}
