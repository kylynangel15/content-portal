<?php

use App\Http\Middleware\OrganizationHeaderMiddleware;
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
        $middleware->redirectGuestsTo(fn () => route('nova.login'));
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        /** custom middlewares */
        $middleware->api(OrganizationHeaderMiddleware::class);
    })
    ->withEvents(discover: [
        __DIR__.'/../app/Features/AccessRequests/Listeners',
        __DIR__.'/../app/Features/Users/Listeners',
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
