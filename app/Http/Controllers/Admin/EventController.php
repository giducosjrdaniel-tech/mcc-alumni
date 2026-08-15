<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Course;
use App\Models\Event;
use App\Models\Notification;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.events.index', [
            'events' => Event::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('event_title', 'like', "%{$term}%"))
                ->withCount('participations')
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', $this->audienceOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_url'] = Upload::image($request->file('image'), 'events');
        $data['event_created'] = now()->format('F j, Y H:i:s');

        $event = Event::create($data);

        Notification::fanOut(
            $this->invitedAlumniIds($event),
            'event',
            $event->id,
            'New event',
            $event->event_title,
        );

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Created event: {$event->event_title}",
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event created.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', $this->audienceOptions() + ['event' => $event]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_url'] = Upload::image($request->file('image'), 'events', $event->image_url);

        $event->update($data);

        ActivityLog::record('update', [
            'username' => $request->user('admin')?->user,
            'details' => "Updated event: {$event->event_title}",
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $event->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived event: {$event->event_title}",
        ]);

        return back()->with('success', 'Event moved to trash.');
    }

    // ------------------------------------------------------------- internals

    protected function audienceOptions(): array
    {
        return [
            'batches' => BatchYr::orderByDesc('batch_yrs')->get(),
            'courses' => Course::orderBy('course_name')->get(),
        ];
    }

    /** Alumni matching the event's invited batches/courses, or everyone if unrestricted. */
    protected function invitedAlumniIds(Event $event)
    {
        $batches = $event->event_invited ?: [];
        $courses = $event->course_invited ?: [];

        return Alumni::verified()
            ->when($batches || $courses, fn ($q) => $q->where(function ($sub) use ($batches, $courses) {
                if ($batches) {
                    $sub->orWhereIn('batch', $batches);
                }
                if ($courses) {
                    $sub->orWhereIn('course', $courses);
                }
            }))
            ->pluck('id');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'event_title' => ['required', 'string', 'max:255'],
            'event_venue' => ['nullable', 'string', 'max:255'],
            'event_date' => ['required', 'string', 'max:100'],
            'event_author' => ['nullable', 'string', 'max:255'],
            'event_description' => ['required', 'string'],
            'event_invited' => ['nullable', 'array'],
            'event_invited.*' => ['string'],
            'course_invited' => ['nullable', 'array'],
            'course_invited.*' => ['string'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);
    }
}
