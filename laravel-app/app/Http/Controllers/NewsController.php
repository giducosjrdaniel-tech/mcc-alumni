<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of news
     */
    public function index()
    {
        $news = News::published()->latest('published_date')->paginate(15);
        return view('news.index', compact('news'));
    }

    /**
     * Show news article
     */
    public function show(News $news)
    {
        $news->incrementViews();
        return view('news.show', compact('news'));
    }

    /**
     * Show form for creating news
     */
    public function create()
    {
        return view('news.create');
    }

    /**
     * Store news in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'published_date' => 'required|date',
            'status' => 'nullable|string|in:Published,Draft',
        ]);

        News::create($validated);

        return redirect()->route('news.index')->with('success', 'News created successfully.');
    }

    /**
     * Show form for editing news
     */
    public function edit(News $news)
    {
        return view('news.edit', compact('news'));
    }

    /**
     * Update news in database
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'published_date' => 'required|date',
            'status' => 'nullable|string|in:Published,Draft',
        ]);

        $news->update($validated);

        return redirect()->route('news.show', $news)->with('success', 'News updated successfully.');
    }

    /**
     * Delete news
     */
    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'News deleted successfully.');
    }

    /**
     * Get news by category
     */
    public function byCategory($category)
    {
        $news = News::published()->byCategory($category)->latest('published_date')->paginate(15);
        return view('news.index', compact('news'));
    }

    /**
     * Get recent news
     */
    public function recent()
    {
        $news = News::published()->recent(30)->paginate(15);
        return view('news.index', compact('news'));
    }
}
