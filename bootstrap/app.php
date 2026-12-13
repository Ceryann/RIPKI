<?php

use App\Http\Middleware\EnsureAccountActive;
use App\Http\Middleware\EnsureJobVisible;
use App\Http\Middleware\EnsureMember;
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
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'member' => EnsureMember::class,
            'visible.job' => EnsureJobVisible::class,
        ]);

        // Midtrans tidak punya token CSRF; keasliannya dicek lewat tanda tangan
        $middleware->preventRequestForgery(except: ['midtrans/notification']);

        // Header keamanan (nosniff, X-Frame-Options, Referrer-Policy, HSTS di HTTPS) untuk semua halaman web
        $middleware->appendToGroup('web', SecurityHeaders::class);

        // Akun yang dinonaktifkan admin langsung dikeluarkan di request berikutnya
        $middleware->appendToGroup('web', EnsureAccountActive::class);

        // User yang sudah login dan membuka halaman khusus tamu (mis. lupa sandi) diarahkan sesuai peran
        $middleware->redirectUsersTo(fn (Request $request) => route(
            $request->user()?->homeRoute() ?? 'employee.dashboard'
        ));

        // Pengunjung yang belum login dan membuka area HR diarahkan ke login tab HR
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('hr', 'hr/*')
            ? route('login', ['role' => 'employer'])
            : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
