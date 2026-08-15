<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlockedIp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::query()
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->when($request->query('q'), fn ($q, $term) => $q->where('username', 'like', "%{$term}%")
                ->orWhere('ip', 'like', "%{$term}%"))
            ->latest('id')
            ->paginate(40)
            ->withQueryString();

        return view('admin.logs.index', [
            'logs' => $logs,
            'types' => ActivityLog::distinct()->orderBy('type')->pluck('type')->filter(),
            'filters' => $request->query(),
        ]);
    }

    public function clear(Request $request): RedirectResponse
    {
        ActivityLog::query()->delete();

        ActivityLog::record('purge', [
            'username' => $request->user('admin')?->user,
            'details' => 'Cleared the activity log',
        ]);

        return back()->with('success', 'Activity log cleared.');
    }

    // ----------------------------------------------------------- IP blocking

    public function blockedIps(): View
    {
        return view('admin.logs.blocked', [
            'blocked' => BlockedIp::latest('id')->paginate(25),
        ]);
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ip_address' => ['required', 'ip', 'unique:blocked_ips,ip_address'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        BlockedIp::create($data);
        Cache::forget('blocked-ips');

        return back()->with('success', "Blocked {$data['ip_address']}.");
    }

    public function unblockIp(BlockedIp $blockedIp): RedirectResponse
    {
        $blockedIp->delete();
        Cache::forget('blocked-ips');

        return back()->with('success', 'Address unblocked.');
    }
}
