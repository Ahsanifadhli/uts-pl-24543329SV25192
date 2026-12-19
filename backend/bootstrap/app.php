<?php

use App\Http\Controllers\HealthController;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // /health didaftarkan tanpa middleware session agar tetap
            // merespons walau basis data (penyimpan session) sedang mati.
            Route::get('/health', [HealthController::class, 'check']);
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Laravel secara bawaan mengarahkan permintaan tanpa token ke rute
        // bernama login. Aplikasi ini hanya menyediakan API dan tidak memiliki
        // rute tersebut, sehingga pengarahan itu berakhir sebagai error 500
        // beserta halaman debug. Nilai null mematikan pengarahan tersebut.
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Seluruh error pada rute /api/ dibalas dalam bentuk JSON, tidak
        // peduli header Accept yang dikirim pengguna. Tanpa aturan ini
        // Laravel membalas dengan halaman HTML, dan bentuk itulah yang
        // sebelumnya membocorkan stack trace beserta isi environment.
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );
    })->create();
