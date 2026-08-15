<?php

use App\Http\Middleware\BlockBannedIps;
use App\Http\Middleware\EnsureAdminUnlocked;
use App\Http\Middleware\TrackVisitor;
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
        $middleware->web(append: [
            BlockBannedIps::class,
        ]);

        $middleware->alias([
            'admin.unlocked' => EnsureAdminUnlocked::class,
            'track.visitor' => TrackVisitor::class,
        ]);

        // Unauthenticated admin requests belong on the admin login screen,
        // not the alumni one.
        $middleware->redirectGuestsTo(fn ($request) => $request->is('admin', 'admin/*')
            ? route('admin.login')
            : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
