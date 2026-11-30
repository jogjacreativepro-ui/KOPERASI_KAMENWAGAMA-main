<?php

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
        // Aplikasi berjalan di belakang reverse proxy (Caddy) yang menangani HTTPS
        $middleware->trustProxies(at: '*');

        // Arahkan guest ke halaman login dan user yang sudah login ke profil
        $middleware->redirectTo(
            guests: '/login',
            users: '/profil',
        );

        // Pengecualian CSRF untuk webhook pembayaran dari Xendit
        $middleware->validateCsrfTokens(except: [
            'webhook/xendit',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
