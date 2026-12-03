<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withViews(
        views: [
            __DIR__.'/../resources/views',
        ],
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'super.admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'track.app.access' => \App\Http\Middleware\TrackSchoolAppAccess::class,
            'school.scope' => \App\Http\Middleware\SetupSchoolScope::class,
            'subscription.active' => \App\Http\Middleware\EnsureActiveSubscription::class,
            'https.redirect' => \App\Http\Middleware\HttpsRedirect::class,
            'role' => \App\Http\Middleware\EnsureHasRole::class,
            'ability' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
        ]);

        $middleware->prepend(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
