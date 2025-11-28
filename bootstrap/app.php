<?php

use App\Http\Middleware\ManageUsersAccess;
use App\Http\Middleware\ValidateRequestHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api()->alias([
            'validate.headers' => ValidateRequestHeaders::class,
            'manage.access' => ManageUsersAccess::class,
        ]);
        $middleware->api()->priority([
            ValidateRequestHeaders::class,
            ManageUsersAccess::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
