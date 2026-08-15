<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Course;
use App\Models\Event;
use App\Models\Forum;
use App\Models\Job;
use App\Models\News;
use App\Models\VisitorStat;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The admin landing page: headline counts, alumni-per-course for a chosen
 * batch year, employment split and the visitor trend.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $batches = BatchYr::orderByDesc('batch_yrs')->get();
        $selectedBatch = $request->query('batch', $batches->first()?->id);

        $courses = Course::orderBy('course_name')->get();

        // Alumni per course, restricted to the selected batch year.
        $perCourse = Alumni::query()
            ->when($selectedBatch, fn ($q) => $q->where('batch', $selectedBatch))
            ->selectRaw('course, COUNT(*) as total')
            ->groupBy('course')
            ->pluck('total', 'course');

        $courseChart = $courses->map(fn (Course $course) => [
            'label' => $course->courCode ?: $course->course_name,
            'total' => (int) ($perCourse[$course->id] ?? 0),
        ]);

        $employment = Alumni::query()
            ->selectRaw('work_status, COUNT(*) as total')
            ->groupBy('work_status')
            ->pluck('total', 'work_status');

        $visitors = VisitorStat::query()
            ->where('date', '>=', now()->subDays(29)->toDateString())
            ->orderBy('date')
            ->get(['date', 'count']);

        return view('admin.dashboard', [
            'stats' => [
                'alumni' => Alumni::count(),
                'jobs' => Job::active()->count(),
                'events' => Event::count(),
                'news' => News::count(),
                'forums' => Forum::count(),
                'visitors' => (int) VisitorStat::sum('count'),
            ],
            'batches' => $batches,
            'selectedBatch' => $selectedBatch,
            'courseChart' => $courseChart,
            'employed' => (int) ($employment['Employed'] ?? 0),
            'unemployed' => (int) ($employment['Unemployed'] ?? 0),
            'employmentBreakdown' => $employment,
            'visitors' => $visitors,
            'recentAlumni' => Alumni::latest('id')->limit(5)->get(),
            'upcomingEvents' => Event::orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
