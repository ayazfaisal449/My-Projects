<?php

use App\Http\Middleware\CheckStripeAccount;
use App\Http\Middleware\CheckUser;
use App\Http\Middleware\CheckUserStatus;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        $middleware->appendToGroup('check.user', [
            CheckUser::class,
        ]);

        $middleware->appendToGroup('check.user.status', [
            CheckUserStatus::class,
        ]);

        $middleware->appendToGroup('check.stripe.account', [
            CheckStripeAccount::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
