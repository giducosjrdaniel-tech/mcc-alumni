<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Refuses requests from addresses the admin has banned.
 */
class BlockBannedIps
{
    public function handle(Request $request, Closure $next): Response
    {
        $blocked = Cache::remember(
            'blocked-ips',
            now()->addMinutes(5),
            fn () => BlockedIp::pluck('ip_address')->all()
        );

        if (in_array($request->ip(), $blocked, true)) {
            abort(403, 'Your access to this site has been restricted.');
        }

        return $next($request);
    }
}
