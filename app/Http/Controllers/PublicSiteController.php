<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\AppVersion;
use App\Models\BatchYr;
use App\Models\ContactQuery;
use App\Models\Course;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Job;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * The marketing/landing site that anyone can browse without signing in.
 */
class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'news' => News::latest('id')->limit(6)->get(),
            'events' => Event::latest('id')->limit(6)->get(),
            'jobs' => Job::active()->latest('id')->limit(6)->get(),
            'stats' => [
                'alumni' => Alumni::count(),
                'events' => Event::count(),
                'jobs' => Job::active()->count(),
                'courses' => Course::count(),
            ],
            'latestBuild' => AppVersion::latest('id')->first(),
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function courses(): View
    {
        return view('public.courses', [
            'courses' => Course::withCount('alumni')->orderBy('course_name')->get(),
        ]);
    }

    // ------------------------------------------------------------------ news

    public function news(Request $request): View
    {
        return view('public.news.index', [
            'news' => News::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('news_title', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(9)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function showNews(News $news): View
    {
        $news->increment('views');

        return view('public.news.show', [
            'news' => $news,
            'related' => News::whereKeyNot($news->id)->latest('id')->limit(4)->get(),
        ]);
    }

    // ---------------------------------------------------------------- events

    public function events(Request $request): View
    {
        return view('public.events.index', [
            'events' => Event::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('event_title', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(9)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function showEvent(Event $event): View
    {
        $event->increment('views');

        return view('public.events.show', [
            'event' => $event,
            'related' => Event::whereKeyNot($event->id)->latest('id')->limit(4)->get(),
        ]);
    }

    // ------------------------------------------------------------------ jobs

    public function jobs(Request $request): View
    {
        return view('public.jobs.index', [
            'jobs' => Job::active()
                ->when($request->query('q'), fn ($q, $term) => $q->where('job_title', 'like', "%{$term}%")
                    ->orWhere('company_name', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(9)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function showJob(Job $job): View
    {
        $job->increment('views');

        return view('public.jobs.show', [
            'job' => $job,
            'related' => Job::active()->whereKeyNot($job->id)->latest('id')->limit(4)->get(),
        ]);
    }

    // --------------------------------------------------------------- gallery

    public function gallery(): View
    {
        return view('public.gallery.index', [
            'albums' => Gallery::withCount('images')->latest('id')->paginate(12),
        ]);
    }

    public function showGallery(Gallery $gallery): View
    {
        $gallery->increment('views');

        return view('public.gallery.show', [
            'album' => $gallery->load('images'),
        ]);
    }

    // ------------------------------------------------------------- directory

    public function directory(Request $request): View
    {
        return view('public.directory.index', [
            'alumni' => Alumni::query()
                ->verified()
                ->search($request->query('q'))
                ->filter($request->query())
                ->orderBy('lastname')
                ->paginate(24)
                ->withQueryString(),
            'courses' => Course::orderBy('course_name')->get(),
            'batches' => BatchYr::orderByDesc('batch_yrs')->get(),
            'filters' => $request->query(),
        ]);
    }

    public function showAlumni(Alumni $alumni): View
    {
        abort_unless($alumni->verified, 404);

        return view('public.directory.show', [
            'alumni' => $alumni->load(['courseRef', 'batchRef']),
        ]);
    }

    // --------------------------------------------------------------- contact

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactQuery::create($data + ['date' => now()->toDateString()]);

        return back()->with('success', 'Thanks — your message has been sent.');
    }

    /** Redirects to the newest published APK build. */
    public function downloadApp(): Response|RedirectResponse
    {
        $build = AppVersion::latest('id')->first();

        if (! $build?->download_url) {
            return back()->withErrors(['app' => 'No mobile build has been published yet.']);
        }

        return redirect($build->download_url);
    }
}
