<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware untuk otorisasi
        $middleware->alias([
            'role'     => \App\Http\Middleware\RoleMiddleware::class,
            'approved' => \App\Http\Middleware\EnsureMemberApproved::class,
        ]);

        // Pengguna yang belum login diarahkan ke halaman login,
        // pengguna yang sudah login tidak bisa membuka halaman login/register lagi.
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        /*
         * ALERT NOTIFICATION saat aplikasi bermasalah.
         * 1. Setiap error dicatat ke channel log khusus "alert" (storage/logs/alert.log).
         * 2. Error database (mis. MySQL mati) ditampilkan sebagai alert yang ramah,
         *    bukan halaman error mentah.
         * 3. Halaman 403/404/419/500 memakai view custom di resources/views/errors.
         */
        $exceptions->report(function (Throwable $e) {
            Log::build([
                'driver' => 'single',
                'path'   => storage_path('logs/alert.log'),
            ])->error('[ALERT] '.$e->getMessage(), [
                'url'  => request()?->fullUrl(),
                'user' => auth()->id(),
                'file' => $e->getFile().':'.$e->getLine(),
            ]);
        });

        $exceptions->render(function (QueryException $e, $request) {
            if (! config('app.debug')) {
                return response()->view('errors.database', [], 500);
            }
        });
    })->create();
