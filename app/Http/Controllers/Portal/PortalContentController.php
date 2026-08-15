<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Job;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Content detail pages inside the portal, plus the two actions alumni can
 * take on them: RSVP to an event and apply for a job.
 */
class PortalContentController extends Controller
{
    public function showNews(Request $request, News $news): View
    {
        $news->increment('views');

        return view('portal.news.show', [
            'news' => $news->load(['comments.alumni', 'comments.replies.alumni']),
            'liked' => $news->isLikedBy($request->user()->id),
        ]);
    }

    public function showEvent(Request $request, Event $event): View
    {
        $event->increment('views');

        return view('portal.events.show', [
            'event' => $event->load(['comments.alumni', 'comments.replies.alumni']),
            'liked' => $event->isLikedBy($request->user()->id),
            'attending' => $event->isAttending($request->user()->id),
            'participants' => $event->participations()->with('alumni')->get(),
        ]);
    }

    public function showJob(Request $request, Job $job): View
    {
        $job->increment('views');

        return view('portal.jobs.show', [
            'job' => $job->load(['comments.alumni', 'comments.replies.alumni']),
            'applied' => Applicant::where('alumni_id', $request->user()->id)
                ->where('unique_id', (string) $job->id)
                ->exists(),
        ]);
    }

    public function gallery(): View
    {
        return view('portal.gallery.index', [
            'albums' => Gallery::withCount('images')->latest('id')->paginate(12),
        ]);
    }

    public function showGallery(Gallery $gallery): View
    {
        $gallery->increment('views');

        return view('portal.gallery.show', ['album' => $gallery->load('images')]);
    }

    /** RSVP toggle for an event. */
    public function participate(Request $request, Event $event): RedirectResponse
    {
        $alumni = $request->user();
        $existing = $event->participations()->where('alumni_id', $alumni->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'You are no longer attending this event.');
        }

        $event->participations()->create([
            'alumni_id' => $alumni->id,
            'participation' => 'Going',
        ]);

        return back()->with('success', 'You are attending this event.');
    }

    /**
     * Register interest in a job posting, prefilled from the alumni profile.
     */
    public function apply(Request $request, Job $job): RedirectResponse
    {
        $alumni = $request->user();

        $already = Applicant::where('alumni_id', $alumni->id)
            ->where('unique_id', (string) $job->id)
            ->exists();

        if ($already) {
            return back()->with('success', 'You have already applied for this role.');
        }

        Applicant::create([
            'unique_id' => (string) $job->id,
            'id_number' => $alumni->studentid,
            'fullname' => $alumni->full_name,
            'email' => $alumni->email,
            'alumni_id' => $alumni->id,
            'contact' => $alumni->contactnumber,
            'dob' => $alumni->birthdate?->toDateString(),
            'year_graduated' => $alumni->batchRef?->batch_yrs,
            'program_graduated' => $alumni->courseRef?->course_name,
            'address' => $alumni->addressline1,
            'sex' => $alumni->gender,
            'admission' => 'pending',
            'is_verified' => false,
        ]);

        return back()->with('success', 'Your application has been submitted.');
    }
}
