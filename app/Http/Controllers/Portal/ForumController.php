<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        return view('portal.forum.index', [
            'forums' => Forum::query()
                ->with('author')
                ->withCount('comments')
                ->when($request->query('q'), fn ($q, $term) => $q->where('forumName', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'forumName' => ['required', 'string', 'max:255'],
            'forumDescription' => ['required', 'string', 'max:10000'],
        ]);

        $forum = Forum::create($data + [
            'alumniId' => $request->user()->id,
            'createdAt' => now()->format('F j, Y H:i:s'),
        ]);

        return redirect()->route('portal.forum.show', $forum)->with('success', 'Discussion started.');
    }

    public function show(Request $request, Forum $forum): View
    {
        return view('portal.forum.show', [
            'forum' => $forum->load(['author', 'comments.alumni', 'comments.replies.alumni']),
            'liked' => $forum->isLikedBy($request->user()->id),
        ]);
    }

    public function destroy(Request $request, Forum $forum): RedirectResponse
    {
        abort_unless($forum->alumniId === $request->user()->id, 403);

        $forum->delete();

        return redirect()->route('portal.forum.index')->with('success', 'Discussion deleted.');
    }
}
