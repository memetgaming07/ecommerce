<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\IsAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 🔹 Alias middleware biar bisa dipanggil pakai 'admin' di route
        $middleware->alias([
            'admin' => IsAdmin::class,
        ]);

        // 🔹 Middleware global (jalan di semua route)
        // kalau kamu mau semua route pakai IsAdmin, aktifkan baris ini
        // $middleware->web([IsAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
