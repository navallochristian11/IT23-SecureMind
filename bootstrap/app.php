<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // On Render, HTTPS ends at Render's proxy. Trusting its X-Forwarded-For/Proto headers lets
        // Laravel see https:// (secure cookies, correct asset links) and the real visitor IP.
        // Only active when TRUSTED_PROXIES is set (the Docker image sets it); local Laragon is unaffected.
        // X-Forwarded-Host is deliberately NOT trusted, so links (e.g. password reset) cannot be poisoned.
        $middleware->trustProxies(
            at: env('TRUSTED_PROXIES'),
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );

        // role:admin, role:admin,trainer, role:learner ...
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Every web request: security headers, and deactivated accounts are signed out immediately.
        $middleware->web(append: [
            SecurityHeaders::class,
            EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
