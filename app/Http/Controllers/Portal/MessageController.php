<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * One-to-one messaging between alumni. The thread view polls
 * `messages.thread` for new lines rather than holding a socket open.
 */
class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        // Most recent message per conversation partner.
        $partnerIds = Message::query()
            ->where('senderId', $me->id)
            ->orWhere('receiverId', $me->id)
            ->get(['senderId', 'receiverId'])
            ->flatMap(fn (Message $m) => [$m->senderId, $m->receiverId])
            ->reject(fn ($id) => $id === $me->id)
            ->unique()
            ->values();

        $conversations = Alumni::whereIn('id', $partnerIds)->get()->map(function (Alumni $partner) use ($me) {
            $latest = Message::between($me->id, $partner->id)->latest('id')->first();

            return [
                'alumni' => $partner,
                'latest' => $latest,
                'unread' => Message::where('senderId', $partner->id)
                    ->where('receiverId', $me->id)
                    ->where('message_active', false)
                    ->count(),
            ];
        })->sortByDesc(fn ($c) => $c['latest']?->id)->values();

        return view('portal.messages.index', [
            'conversations' => $conversations,
            'contacts' => Alumni::verified()->whereKeyNot($me->id)->orderBy('lastname')->limit(50)->get(),
        ]);
    }

    public function thread(Request $request, Alumni $alumni): JsonResponse|View
    {
        $me = $request->user();

        $messages = Message::between($me->id, $alumni->id)->oldest('id')->get();

        // Opening a thread marks the other side's messages as read.
        Message::where('senderId', $alumni->id)
            ->where('receiverId', $me->id)
            ->where('message_active', false)
            ->update(['message_active' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'messages' => $messages->map(fn (Message $m) => [
                    'id' => $m->id,
                    'mine' => $m->senderId === $me->id,
                    'content' => $m->content,
                    'timestamp' => $m->timestamp,
                ]),
            ]);
        }

        return view('portal.messages.thread', [
            'partner' => $alumni,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, Alumni $alumni): JsonResponse
    {
        $data = $request->validate(['content' => ['required', 'string', 'max:5000']]);

        $message = Message::create([
            'senderId' => $request->user()->id,
            'receiverId' => $alumni->id,
            'content' => $data['content'],
            'timestamp' => now()->format('F j, Y H:i:s'),
            'message_active' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'content' => $message->content,
                'timestamp' => $message->timestamp,
                'mine' => true,
            ],
        ]);
    }

    public function markRead(Request $request, Alumni $alumni): JsonResponse
    {
        Message::where('senderId', $alumni->id)
            ->where('receiverId', $request->user()->id)
            ->update(['message_active' => true]);

        return response()->json(['success' => true]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => Message::unreadFor($request->user()->id)->count(),
        ]);
    }
}
