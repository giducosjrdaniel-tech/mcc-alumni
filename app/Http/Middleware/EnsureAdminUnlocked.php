<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * While the admin console is locked, every route except the lock screen
 * itself redirects back to it.
 */
class EnsureAdminUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('admin_locked') && ! $request->routeIs('admin.lock.*', 'admin.logout')) {
            return redirect()->route('admin.lock.show');
        }

        return $next($request);
    }
}
