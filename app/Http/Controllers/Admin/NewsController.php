<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\News;
use App\Models\Notification;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.news.index', [
            'news' => News::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('news_title', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_url'] = Upload::image($request->file('image'), 'news');
        $data['news_created'] = now()->format('F j, Y H:i:s');

        $news = News::create($data);

        Notification::fanOut(
            Alumni::verified()->pluck('id'),
            'news',
            $news->id,
            'New announcement',
            $news->news_title,
        );

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Published news: {$news->news_title}",
        ]);

        return redirect()->route('admin.news.index')->with('success', 'News published.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['news' => $news]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_url'] = Upload::image($request->file('image'), 'news', $news->image_url);

        $news->update($data);

        ActivityLog::record('update', [
            'username' => $request->user('admin')?->user,
            'details' => "Updated news: {$news->news_title}",
        ]);

        return redirect()->route('admin.news.index')->with('success', 'News updated.');
    }

    public function destroy(Request $request, News $news): RedirectResponse
    {
        $news->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived news: {$news->news_title}",
        ]);

        return back()->with('success', 'News moved to trash.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'news_title' => ['required', 'string', 'max:255'],
            'news_author' => ['nullable', 'string', 'max:255'],
            'news_description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);
    }
}
