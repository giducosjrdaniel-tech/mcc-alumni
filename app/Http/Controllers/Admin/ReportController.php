<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Course;
use App\Models\Event;
use App\Models\Job;
use App\Models\News;
use App\Models\SurveySet;
use App\Models\VisitorStat;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Reporting centre: alumni demographics, event participation, survey results
 * and the membership/analytics overview.
 */
class ReportController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.reports.dashboard', [
            'totals' => [
                'alumni' => Alumni::count(),
                'verified' => Alumni::verified()->count(),
                'events' => Event::count(),
                'jobs' => Job::count(),
                'news' => News::count(),
                'surveys' => SurveySet::count(),
            ],
        ]);
    }

    public function alumni(Request $request): View
    {
        $query = Alumni::query()->filter($request->query())->search($request->query('q'));

        $courses = Course::pluck('course_name', 'id');
        $batches = BatchYr::pluck('batch_yrs', 'id');

        return view('admin.reports.alumni', [
            'alumni' => (clone $query)->orderBy('lastname')->paginate(50)->withQueryString(),
            'courses' => $courses,
            'batches' => $batches,
            'filters' => $request->query(),
            'byCourse' => (clone $query)->selectRaw('course, COUNT(*) as total')->groupBy('course')->pluck('total', 'course'),
            'byBatch' => (clone $query)->selectRaw('batch, COUNT(*) as total')->groupBy('batch')->pluck('total', 'batch'),
            'byGender' => (clone $query)->selectRaw('gender, COUNT(*) as total')->groupBy('gender')->pluck('total', 'gender'),
            'byStatus' => (clone $query)->selectRaw('work_status, COUNT(*) as total')->groupBy('work_status')->pluck('total', 'work_status'),
            'total' => (clone $query)->count(),
        ]);
    }

    public function events(Request $request): View
    {
        $events = Event::query()
            ->withCount('participations')
            ->when($request->query('q'), fn ($q, $term) => $q->where('event_title', 'like', "%{$term}%"))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.reports.events', [
            'events' => $events,
            'filters' => $request->query(),
            'totalParticipation' => \App\Models\EventParticipation::count(),
        ]);
    }

    public function surveys(): View
    {
        return view('admin.reports.surveys', [
            'surveys' => SurveySet::withCount(['questions', 'logs'])->latest('id')->paginate(25),
        ]);
    }

    /** Per-question results for one survey. */
    public function surveyDetail(SurveySet $survey): View
    {
        $survey->load('questions');

        $results = $survey->questions->map(fn ($question) => [
            'question' => $question,
            'tally' => $question->expectsOptions() ? $question->optionTally() : [],
            'responses' => $question->expectsOptions()
                ? collect()
                : $question->answers()->with('alumni')->latest('id')->limit(200)->get(),
        ]);

        return view('admin.reports.survey-detail', [
            'survey' => $survey,
            'results' => $results,
            'respondents' => $survey->logs()->with('alumni')->get(),
        ]);
    }

    public function analytics(): View
    {
        $byYear = Alumni::query()
            ->join('batch_yr', 'alumni.batch', '=', 'batch_yr.id')
            ->selectRaw('batch_yr.batch_yrs as year, COUNT(*) as total')
            ->groupBy('batch_yr.batch_yrs')
            ->orderBy('batch_yr.batch_yrs')
            ->pluck('total', 'year');

        return view('admin.reports.analytics', [
            'byYear' => $byYear,
            'byStatus' => Alumni::selectRaw('work_status, COUNT(*) as total')->groupBy('work_status')->pluck('total', 'work_status'),
            'byClassification' => Alumni::selectRaw('work_classification, COUNT(*) as total')->groupBy('work_classification')->pluck('total', 'work_classification'),
            'byCity' => Alumni::selectRaw('city, COUNT(*) as total')->whereNotNull('city')->groupBy('city')->orderByDesc('total')->limit(15)->pluck('total', 'city'),
            'visitors' => VisitorStat::orderBy('date')->limit(90)->get(),
            'membership' => [
                'total' => Alumni::count(),
                'verified' => Alumni::verified()->count(),
                'completed' => Alumni::where('forms_completed', true)->count(),
            ],
        ]);
    }

    /**
     * CSV export for any report type.
     */
    public function export(Request $request, string $type): StreamedResponse
    {
        [$header, $rows] = match ($type) {
            'alumni' => $this->alumniExport($request),
            'events' => $this->eventExport(),
            'surveys' => $this->surveyExport(),
            default => abort(404),
        };

        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
        }, "{$type}-report-".now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    protected function alumniExport(Request $request): array
    {
        $courses = Course::pluck('course_name', 'id');
        $batches = BatchYr::pluck('batch_yrs', 'id');

        $rows = Alumni::query()
            ->filter($request->query())
            ->search($request->query('q'))
            ->orderBy('lastname')
            ->get()
            ->map(fn (Alumni $a) => [
                $a->studentid, $a->lastname, $a->firstname, $a->email,
                $courses[$a->course] ?? '', $batches[$a->batch] ?? '',
                $a->gender, $a->work_status, $a->company, $a->position,
            ]);

        return [
            ['Student ID', 'Last Name', 'First Name', 'Email', 'Course', 'Batch', 'Gender', 'Work Status', 'Company', 'Position'],
            $rows,
        ];
    }

    protected function eventExport(): array
    {
        $rows = Event::withCount('participations')->get()
            ->map(fn (Event $e) => [$e->event_title, $e->event_date, $e->event_venue, $e->participations_count]);

        return [['Event', 'Date', 'Venue', 'Participants'], $rows];
    }

    protected function surveyExport(): array
    {
        $rows = SurveySet::withCount(['questions', 'logs'])->get()
            ->map(fn (SurveySet $s) => [$s->survey_title, $s->survey_start, $s->survey_end, $s->questions_count, $s->logs_count]);

        return [['Survey', 'Opens', 'Closes', 'Questions', 'Responses'], $rows];
    }
}
