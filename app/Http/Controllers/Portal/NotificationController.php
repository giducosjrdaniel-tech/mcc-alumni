<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('portal.notifications.index', [
            'notifications' => $request->user()->notifications()->latest('id')->paginate(30),
        ]);
    }

    /** Feeds the navbar bell dropdown. */
    public function recent(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->notifications()
            ->latest('id')
            ->limit(10)
            ->get();

        return response()->json([
            'unread' => $request->user()->notifications()->unread()->count(),
            'items' => $notifications->map(fn (Notification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'url' => $n->url,
                'is_read' => $n->is_read,
                'ago' => $n->created_at?->diffForHumans(),
            ]),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->notifications()->unread()->update(['is_read' => true]);

        return $request->expectsJson()
            ? response()->json(['success' => true])
            : back();
    }
}
