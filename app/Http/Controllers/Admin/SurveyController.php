<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Course;
use App\Models\Notification;
use App\Models\Question;
use App\Models\SurveySet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SurveyController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.surveys.index', [
            'surveys' => SurveySet::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('survey_title', 'like', "%{$term}%"))
                ->withCount(['questions', 'logs'])
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.surveys.create', $this->audienceOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['surveys_created'] = now()->format('F j, Y H:i:s');

        $survey = SurveySet::create($data);

        Notification::fanOut(
            $this->invitedAlumniIds($survey),
            'survey',
            $survey->id,
            'New survey',
            $survey->survey_title,
        );

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Created survey: {$survey->survey_title}",
        ]);

        return redirect()->route('admin.surveys.show', $survey)->with('success', 'Survey created. Add questions below.');
    }

    /** The question builder for one survey. */
    public function show(SurveySet $survey): View
    {
        return view('admin.surveys.show', [
            'survey' => $survey->load('questions'),
            'types' => Question::TYPES,
        ]);
    }

    public function edit(SurveySet $survey): View
    {
        return view('admin.surveys.edit', $this->audienceOptions() + ['survey' => $survey]);
    }

    public function update(Request $request, SurveySet $survey): RedirectResponse
    {
        $survey->update($this->validated($request));

        return redirect()->route('admin.surveys.index')->with('success', 'Survey updated.');
    }

    public function destroy(Request $request, SurveySet $survey): RedirectResponse
    {
        $survey->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived survey: {$survey->survey_title}",
        ]);

        return back()->with('success', 'Survey moved to trash.');
    }

    // ------------------------------------------------------------ questions

    public function storeQuestion(Request $request, SurveySet $survey): RedirectResponse
    {
        $data = $this->validatedQuestion($request);

        $survey->questions()->create($data + [
            'date_create' => now()->format('F j, Y H:i:s'),
        ]);

        return back()->with('success', 'Question added.');
    }

    public function updateQuestion(Request $request, Question $question): RedirectResponse
    {
        $question->update($this->validatedQuestion($request));

        return back()->with('success', 'Question updated.');
    }

    public function destroyQuestion(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Question removed.');
    }

    // ------------------------------------------------------------- internals

    protected function audienceOptions(): array
    {
        return [
            'batches' => BatchYr::orderByDesc('batch_yrs')->get(),
            'courses' => Course::orderBy('course_name')->get(),
        ];
    }

    protected function invitedAlumniIds(SurveySet $survey)
    {
        $batches = $survey->survey_batch ?: [];
        $courses = $survey->survey_courses ?: [];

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
            'survey_title' => ['required', 'string', 'max:255'],
            'survey_desc' => ['nullable', 'string'],
            'survey_batch' => ['nullable', 'array'],
            'survey_batch.*' => ['string'],
            'survey_courses' => ['nullable', 'array'],
            'survey_courses.*' => ['string'],
            'survey_start' => ['nullable', 'date'],
            'survey_end' => ['nullable', 'date', 'after_or_equal:survey_start'],
        ]);
    }

    protected function validatedQuestion(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string'],
            'type' => ['required', 'in:'.implode(',', array_keys(Question::TYPES))],
            'frm_option' => ['nullable', 'array'],
            'frm_option.*' => ['nullable', 'string'],
        ]);

        // Choice-less types must not carry stale options.
        $data['frm_option'] = in_array($data['type'], ['radio', 'checkbox', 'select'], true)
            ? array_values(array_filter($data['frm_option'] ?? []))
            : null;

        return $data;
    }
}
