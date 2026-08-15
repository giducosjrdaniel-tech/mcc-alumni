<?php

namespace App\Http\Middleware;

use App\Models\VisitorStat;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Counts one visit per session per day on the public site, feeding the
 * visitor chart on the admin dashboard.
 */
class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $today = now()->toDateString();

        if ($request->isMethod('GET') && $request->session()->get('visit_counted_on') !== $today) {
            $request->session()->put('visit_counted_on', $today);
            VisitorStat::hit();
        }

        return $next($request);
    }
}
