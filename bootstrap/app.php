<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Obsługa wygasłego tokenu CSRF (419)
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            // Jeśli to żądanie AJAX, zwróć JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesja wygasła. Zaloguj się ponownie.',
                    'redirect' => '/login'
                ], 419);
            }
            
            // Jeśli to logout, po prostu przekieruj
            if ($request->is('logout')) {
                return redirect('/login')->with('message', 'Zostałeś wylogowany');
            }
            
            // W innych przypadkach przekieruj do logowania
            return redirect('/login')->with('error', 'Sesja wygasła. Zaloguj się ponownie.');
        });
    })->create();
