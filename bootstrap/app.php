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

        // And the mirror image: someone already signed in who opens a sign-in
        // screen belongs on their own landing spot. Without this, Laravel falls
        // back to the first route named "dashboard" or "home" -- and "home" here
        // is the public marketing page, so signed-in admins opening
        // /admin/login were bounced out to the public site.
        $middleware->redirectUsersTo(fn ($request) => $request->is('admin', 'admin/*')
            ? route('admin.dashboard')
            : route('portal.feed'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
