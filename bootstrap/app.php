<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // User yang sudah login lalu membuka /login atau /register
        // dialihkan ke /dashboard, lalu dibelokkan sesuai role.
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 419 Page Expired: token CSRF kedaluwarsa / tidak cocok.
        // Biasanya terjadi karena dua tab memakai session yang sama
        // (login di tab lain mengganti token), atau session sudah habis.
        $exceptions->render(function (HttpException $e, $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            // Logout dengan token basi tetap dianggap logout biasa
            if ($request->routeIs('logout')) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('status', 'Kamu sudah keluar.');
            }

            $pesan = 'Halaman sudah kedaluwarsa. Silakan coba lagi.';

            return back()->with('status', $pesan)->with('error', $pesan);
        });
    })->create();
