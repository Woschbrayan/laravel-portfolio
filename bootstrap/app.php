<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // No "web" group: the pages need no session, so visitors receive no cookies.
        using: fn () => Route::group([], base_path('routes/web.php')),
    )
    ->withMiddleware(fn (Middleware $middleware) => $middleware->append(SecurityHeaders::class))
    ->withExceptions(fn (Exceptions $exceptions) => null)
    ->create();
