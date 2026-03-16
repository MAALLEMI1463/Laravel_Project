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
    ->withMiddleware(function (Middleware $middleware) {

        // Exclure webhook Stripe du CSRF
        $middleware->validateCsrfTokens(except: [
            'stripe/webhook',
        ]);

        // ✅ Redirection si non authentifié selon le guard
        $middleware->redirectGuestsTo(function ($request) {
            // Si la route concerne le guard client → rediriger vers login client
            if ($request->routeIs('client.*') || $request->is('home2')) {
                return route('client.login');
            }
            // Sinon redirection login classique (User)
            return route('login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();