<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Job;
use App\Models\News;
use App\Models\SurveySet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The Trash section. Replaces the legacy deleted_* mirror tables and their
 * per-entity retrieve/delete scripts with one soft-delete driven controller.
 */
class TrashController extends Controller
{
    /**
     * Archivable entities, keyed by the {type} route segment.
     *
     * @var array<string, array{model: class-string<Model>, label: string, title: string}>
     */
    protected const TYPES = [
        'alumni' => ['model' => Alumni::class, 'label' => 'Alumni', 'title' => 'lastname'],
        'news' => ['model' => News::class, 'label' => 'News', 'title' => 'news_title'],
        'events' => ['model' => Event::class, 'label' => 'Events', 'title' => 'event_title'],
        'jobs' => ['model' => Job::class, 'label' => 'Jobs', 'title' => 'job_title'],
        'gallery' => ['model' => Gallery::class, 'label' => 'Gallery', 'title' => 'gallery_name'],
        'surveys' => ['model' => SurveySet::class, 'label' => 'Surveys', 'title' => 'survey_title'],
    ];

    public function index(string $type): View
    {
        $config = $this->config($type);

        return view('admin.trash.index', [
            'type' => $type,
            'label' => $config['label'],
            'titleColumn' => $config['title'],
            'items' => $config['model']::onlyTrashed()->latest('deleted_at')->paginate(20),
            'counts' => static::counts(),
        ]);
    }

    public function restore(Request $request, string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $item = $config['model']::onlyTrashed()->findOrFail($id);
        $item->restore();

        ActivityLog::record('restore', [
            'username' => $request->user('admin')?->user,
            'details' => "Restored {$config['label']} #{$id}",
        ]);

        return back()->with('success', "{$config['label']} restored.");
    }

    public function purge(Request $request, string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $item = $config['model']::onlyTrashed()->findOrFail($id);
        $item->forceDelete();

        ActivityLog::record('purge', [
            'username' => $request->user('admin')?->user,
            'details' => "Permanently deleted {$config['label']} #{$id}",
        ]);

        return back()->with('success', "{$config['label']} permanently deleted.");
    }

    public function restoreAll(Request $request, string $type): RedirectResponse
    {
        $config = $this->config($type);
        $count = $config['model']::onlyTrashed()->restore();

        ActivityLog::record('restore', [
            'username' => $request->user('admin')?->user,
            'details' => "Restored all archived {$config['label']} ({$count})",
        ]);

        return back()->with('success', "Restored {$count} item(s).");
    }

    public function purgeAll(Request $request, string $type): RedirectResponse
    {
        $config = $this->config($type);

        $count = 0;
        // forceDelete row by row so each model's delete cascades run.
        $config['model']::onlyTrashed()->cursor()->each(function (Model $item) use (&$count) {
            $item->forceDelete();
            $count++;
        });

        ActivityLog::record('purge', [
            'username' => $request->user('admin')?->user,
            'details' => "Emptied {$config['label']} trash ({$count})",
        ]);

        return back()->with('success', "Permanently deleted {$count} item(s).");
    }

    /**
     * Per-type trashed counts for the sidebar badges.
     *
     * @return array<string, int>
     */
    public static function counts(): array
    {
        $counts = [];

        foreach (static::TYPES as $key => $config) {
            $counts[$key] = $config['model']::onlyTrashed()->count();
        }

        return $counts;
    }

    /** @return array{model: class-string<Model>, label: string, title: string} */
    protected function config(string $type): array
    {
        abort_unless(isset(static::TYPES[$type]), 404);

        return static::TYPES[$type];
    }
}
