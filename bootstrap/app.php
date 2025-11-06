<?php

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
        
        // ---------------------------------------------------
        // TAMBAHKAN DI SINI
        // Ini adalah pengganti $routeMiddleware di Kernel.php
        $middleware->alias([
            'cek.api.key' => \App\Http\Middleware\CekApiKey::class,
            
            // 'auth:api' dari JWT biasanya akan terdaftar otomatis
            // oleh package-nya, tetapi jika tidak, Anda
            // mungkin perlu mendaftarkannya juga di sini.
        ]);
        // ---------------------------------------------------

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // ...
    })->create();