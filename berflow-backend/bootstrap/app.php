<?php

use App\Http\Middleware\CheckSubscription;
use App\Http\Middleware\CheckUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'               => RoleMiddleware::class,
            'permission'         => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'check.user'         => CheckUser::class,
            'subscription'       => CheckSubscription::class,

        ]);
        $middleware->validateCsrfTokens(except: [
            'subscription/webhook/stripe',
            'subscription/webhook/paypal',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

    })
    ->create();

// use App\Http\Middleware\CheckUser;
// use Illuminate\Foundation\Application;
// use Spatie\Permission\Middleware\RoleMiddleware;
// use Illuminate\Foundation\Configuration\Exceptions;
// use Illuminate\Foundation\Configuration\Middleware;
// use Spatie\Permission\Middleware\PermissionMiddleware;

// use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
// return Application::configure(dirname(__DIR__))
//     ->withRouting(
//         web: __DIR__ . '/../routes/web.php',
//         commands: __DIR__ . '/../routes/console.php',
//         health: '/up',

//     )
//     ->withMiddleware(function (Middleware $middleware) {
//         $middleware->alias([
//             'role'               => RoleMiddleware::class,
//             'permission'         => PermissionMiddleware::class,

//             'role_or_permission' => RoleOrPermissionMiddleware::class,
//             'role.admin'    => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'admin'),
//             'role.doctor'   => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'doctor|doctor nurse'),
//             'role.owner'    => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'owner'),
//             'role.pharmacy' => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'pharmacy'),
//             'role.doctor nurse'    => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'doctor nurse'),
//             'role.hospital nurse'    => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'hospital nurse'),
//             'role.patient'  => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'patient'),
//             'role.hospital' => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'hospital|hospital nurse'),
//             'role.lab'      => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'lab'),
//             'role.doctor user'      => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'doctor user'),
//             'role.hospital user'      => fn ($request, $next)

//                 => app(RoleMiddleware::class)->handle($request, $next, 'hospital user'),
//             'check.user'    => CheckUser::class,
//         ]);

//     })->create();
// ->withMiddleware(function (Middleware $middleware) {
//     // Register role middleware for specific user types
//     $middleware->appendToGroup('role.admin', [
//         RoleMiddleware::class . ':admin',
//     ]);
//     $middleware->appendToGroup('role.owner', [
//         RoleMiddleware::class . ':owner',
//     ]);
//     $middleware->appendToGroup('role.pharmacy', [
//         RoleMiddleware::class . ':pharmacy',
//     ]);
//     $middleware->appendToGroup('role.doctor', [
//         RoleMiddleware::class . ':doctor',
//     ]);
//     $middleware->appendToGroup('role.patient', [
//         RoleMiddleware::class . ':patient',
//     ]);
//     $middleware->appendToGroup('role.hospital', [
//         RoleMiddleware::class . ':hospital',
//     ]);
//     $middleware->appendToGroup('check.user', [
//         CheckUser::class,
//     ]);
//     $middleware->appendToGroup('role.lab', [
//         RoleMiddleware::class . ':lab',
//     ]);
//     $middleware->appendToGroup('role.nurse', [
//         RoleMiddleware::class . ':Nurse',
//     ]);
