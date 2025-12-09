<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'customer' => \App\Http\Middleware\CustomerMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
            'force.https' => \App\Http\Middleware\ForceHttpsMiddleware::class,
        ]);

        // Apply HTTPS middleware globally
        $middleware->web(append: [
            \App\Http\Middleware\ForceHttpsMiddleware::class,
        ]);

        // Cấu hình redirect cho authentication
        $middleware->redirectTo(function ($request) {
            if (! $request->expectsJson()) {
                return route('admin.login');
            }
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
