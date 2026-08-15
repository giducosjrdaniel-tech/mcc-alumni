<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Event;
use App\Models\Forum;
use App\Models\Job;
use App\Models\News;
use App\Models\SurveySet;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The alumni home feed: announcements, invited events, job openings and a
 * prompt for any survey the alumni still owes a response to.
 */
class FeedController extends Controller
{
    public function index(Request $request): View
    {
        $alumni = $request->user();

        $pendingSurveys = SurveySet::availableTo($alumni)
            ->whereDoesntHave('logs', fn ($q) => $q->where('alumni_id', $alumni->id))
            ->get();

        return view('portal.feed', [
            'news' => News::latest('id')->limit(10)->get(),
            'events' => Event::visibleTo($alumni)->latest('id')->limit(10)->get(),
            'jobs' => Job::active()->latest('id')->limit(10)->get(),
            'forums' => Forum::with('author')->withCount('comments')->latest('id')->limit(5)->get(),
            'pendingSurveys' => $pendingSurveys,
            'suggestedAlumni' => Alumni::verified()
                ->whereKeyNot($alumni->id)
                ->where('batch', $alumni->batch)
                ->inRandomOrder()
                ->limit(6)
                ->get(),
        ]);
    }

    /** Global search across alumni, news, events and jobs. */
    public function search(Request $request): View
    {
        $term = trim((string) $request->query('q'));

        return view('portal.search', [
            'term' => $term,
            'alumni' => $term ? Alumni::verified()->search($term)->limit(20)->get() : collect(),
            'news' => $term ? News::where('news_title', 'like', "%{$term}%")->limit(20)->get() : collect(),
            'events' => $term ? Event::where('event_title', 'like', "%{$term}%")->limit(20)->get() : collect(),
            'jobs' => $term ? Job::active()->where('job_title', 'like', "%{$term}%")->limit(20)->get() : collect(),
        ]);
    }
}
