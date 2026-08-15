<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\Category;
use App\Models\Job;
use App\Models\Notification;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.jobs.index', [
            'jobs' => Job::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('job_title', 'like', "%{$term}%")
                    ->orWhere('company_name', 'like', "%{$term}%"))
                ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.jobs.create', ['categories' => Category::orderBy('category_name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = Upload::image($request->file('image'), 'jobs');
        $data['logo_path'] = Upload::image($request->file('logo'), 'jobs/logos');
        $data['job_created'] = now()->format('F j, Y H:i:s');

        $job = Job::create($data);

        Notification::fanOut(
            Alumni::verified()->pluck('id'),
            'job',
            $job->id,
            'New job opportunity',
            "{$job->job_title} at {$job->company_name}",
        );

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Posted job: {$job->job_title}",
        ]);

        return redirect()->route('admin.jobs.index')->with('success', 'Job posted.');
    }

    public function edit(Job $job): View
    {
        return view('admin.jobs.edit', [
            'job' => $job,
            'categories' => Category::orderBy('category_name')->get(),
        ]);
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = Upload::image($request->file('image'), 'jobs', $job->image_path);
        $data['logo_path'] = Upload::image($request->file('logo'), 'jobs/logos', $job->logo_path);

        $job->update($data);

        ActivityLog::record('update', [
            'username' => $request->user('admin')?->user,
            'details' => "Updated job: {$job->job_title}",
        ]);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated.');
    }

    public function destroy(Request $request, Job $job): RedirectResponse
    {
        $job->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived job: {$job->job_title}",
        ]);

        return back()->with('success', 'Job moved to trash.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'job_title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'job_description' => ['required', 'string'],
            'expertise_specification' => ['nullable', 'string'],
            'about_the_role' => ['nullable', 'string'],
            'status' => ['required', 'in:Active,Inactive'],
            'work_time' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'job_categories' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:8192'],
            'logo' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
