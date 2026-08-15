<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\Commentables;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Comments, threaded replies and heart reactions across news, events, jobs
 * and forum threads. Every action answers JSON for the inline widgets and
 * falls back to a redirect for non-JS submissions.
 */
class CommentController extends Controller
{
    public function store(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['comment' => ['required', 'string', 'max:5000']]);

        $config = Commentables::resolve($type);
        Commentables::content($type, $id); // 404s if the content is gone

        $comment = $config['comment']::create([
            $config['key'] => $id,
            'alumni_id' => $request->user()->id,
            'comment' => $data['comment'],
            'date_commented' => now()->format('F j, Y H:i:s'),
        ]);

        $comment->load('alumni');

        return $this->respond($request, [
            'status' => 'success',
            'comment' => [
                'id' => $comment->id,
                'body' => $comment->comment,
                'author' => $comment->alumni->full_name,
                'avatar' => $comment->alumni->avatar_url,
                'date' => $comment->date_commented,
            ],
        ], 'Comment posted.');
    }

    public function reply(Request $request, string $type, int $comment): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['comment' => ['required', 'string', 'max:5000']]);

        $parent = Commentables::comment($type, $comment);
        $config = Commentables::resolve($type);

        $reply = $config['comment']::create([
            $config['key'] => $parent->{$config['key']},
            'parent_id' => $parent->id,
            'alumni_id' => $request->user()->id,
            'comment' => $data['comment'],
            'date_commented' => now()->format('F j, Y H:i:s'),
            'date_replied' => now()->format('F j, Y H:i:s'),
        ]);

        $reply->load('alumni');

        return $this->respond($request, [
            'status' => 'success',
            'reply' => [
                'id' => $reply->id,
                'body' => $reply->comment,
                'author' => $reply->alumni->full_name,
                'avatar' => $reply->alumni->avatar_url,
                'date' => $reply->date_replied,
            ],
        ], 'Reply posted.');
    }

    /** Heart/unheart a piece of content. */
    public function react(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $content = Commentables::content($type, $id);
        $liked = $content->toggleReaction($request->user()->id);

        return $this->respond($request, [
            'success' => true,
            'is_liked' => $liked,
            'heart_count' => $content->heart_count,
        ], $liked ? 'Liked.' : 'Like removed.');
    }

    /** Heart/unheart a comment. */
    public function reactToComment(Request $request, string $type, int $comment): JsonResponse|RedirectResponse
    {
        $model = Commentables::comment($type, $comment);
        $liked = $model->toggleReaction($request->user()->id);

        return $this->respond($request, [
            'success' => true,
            'is_liked' => $liked,
            'heart_count' => $model->heart_count,
        ], $liked ? 'Liked.' : 'Like removed.');
    }

    /** Authors may delete their own comments. */
    public function destroy(Request $request, string $type, int $comment): JsonResponse|RedirectResponse
    {
        $model = Commentables::comment($type, $comment);

        abort_unless($model->alumni_id === $request->user()->id, 403);

        $model->delete();

        return $this->respond($request, ['status' => 'success'], 'Comment deleted.');
    }

    protected function respond(Request $request, array $payload, string $message): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json($payload)
            : back()->with('success', $message);
    }
}
