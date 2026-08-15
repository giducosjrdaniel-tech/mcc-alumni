<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Category;
use App\Models\Course;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $alumni = Alumni::query()
            ->search($request->query('q'))
            ->filter($request->query())
            ->orderBy('lastname')
            ->paginate(25)
            ->withQueryString();

        return view('admin.alumni.index', $this->formData() + [
            'alumni' => $alumni,
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.alumni.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_url'] = Upload::image($request->file('image'), 'alumni');

        $alumni = Alumni::create($data);

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Added alumni {$alumni->full_name}",
        ]);

        return redirect()->route('admin.alumni.index')->with('success', 'Alumni added.');
    }

    public function show(Alumni $alumni): View
    {
        $alumni->load(['participations.event', 'surveyLogs.survey']);

        return view('admin.alumni.show', $this->formData() + ['alumni' => $alumni]);
    }

    public function edit(Alumni $alumni): View
    {
        return view('admin.alumni.edit', $this->formData() + ['alumni' => $alumni]);
    }

    public function update(Request $request, Alumni $alumni): RedirectResponse
    {
        $data = $this->validated($request, $alumni);
        $data['image_url'] = Upload::image($request->file('image'), 'alumni', $alumni->image_url);

        $alumni->update($data);

        ActivityLog::record('update', [
            'username' => $request->user('admin')?->user,
            'details' => "Updated alumni {$alumni->full_name}",
        ]);

        return redirect()->route('admin.alumni.index')->with('success', 'Alumni updated.');
    }

    /** Soft delete — the record moves to Trash and can be restored. */
    public function destroy(Request $request, Alumni $alumni): RedirectResponse
    {
        $alumni->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived alumni {$alumni->full_name}",
        ]);

        return back()->with('success', 'Alumni moved to trash.');
    }

    /**
     * Employment tracking view — the legacy "Alumni Status" / field of work page.
     */
    public function status(Request $request): View
    {
        $query = Alumni::query()->filter($request->query())->search($request->query('q'));

        $summary = (clone $query)
            ->selectRaw('work_status, COUNT(*) as total')
            ->groupBy('work_status')
            ->pluck('total', 'work_status');

        return view('admin.alumni.status', $this->formData() + [
            'alumni' => $query->orderBy('lastname')->paginate(25)->withQueryString(),
            'summary' => $summary,
            'filters' => $request->query(),
        ]);
    }

    public function print(Request $request): View
    {
        return view('admin.alumni.print', [
            'alumni' => Alumni::query()
                ->search($request->query('q'))
                ->filter($request->query())
                ->orderBy('lastname')
                ->get(),
            'courses' => Course::pluck('course_name', 'id'),
            'batches' => BatchYr::pluck('batch_yrs', 'id'),
            'filters' => $request->query(),
        ]);
    }

    /** CSV export of the current filter selection. */
    public function export(Request $request): StreamedResponse
    {
        $courses = Course::pluck('course_name', 'id');
        $batches = BatchYr::pluck('batch_yrs', 'id');

        $rows = Alumni::query()
            ->search($request->query('q'))
            ->filter($request->query())
            ->orderBy('lastname')
            ->cursor();

        $filename = 'alumni-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($rows, $courses, $batches) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Student ID', 'Last Name', 'First Name', 'Middle Name', 'Email',
                'Contact', 'Gender', 'Course', 'Batch', 'Work Status',
                'Company', 'Position', 'City', 'State',
            ]);

            foreach ($rows as $a) {
                fputcsv($out, [
                    $a->studentid, $a->lastname, $a->firstname, $a->middlename, $a->email,
                    $a->contactnumber, $a->gender,
                    $courses[$a->course] ?? '', $batches[$a->batch] ?? '',
                    $a->work_status, $a->company, $a->position, $a->city, $a->state,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Bulk import from a CSV of alumni records.
     *
     * The legacy build used PhpSpreadsheet for .xlsx; CSV keeps the import
     * dependency-free. Save the sheet as CSV before uploading.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt']]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = array_map(
            fn ($h) => str($h)->trim()->lower()->replace(' ', '_')->toString(),
            fgetcsv($handle) ?: []
        );

        $allowed = (new Alumni)->getFillable();
        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($handle, $header, $allowed, &$created, &$skipped) {
            while (($row = fgetcsv($handle)) !== false) {
                $data = array_intersect_key(
                    array_combine($header, array_pad($row, count($header), null)),
                    array_flip($allowed)
                );

                // A row is only usable if it can identify a person.
                if (blank($data['lastname'] ?? null) || blank($data['email'] ?? null)) {
                    $skipped++;

                    continue;
                }

                if (Alumni::where('email', $data['email'])->exists()) {
                    $skipped++;

                    continue;
                }

                Alumni::create($data);
                $created++;
            }
        });

        fclose($handle);

        ActivityLog::record('import', [
            'username' => $request->user('admin')?->user,
            'details' => "Imported {$created} alumni ({$skipped} skipped)",
        ]);

        return back()->with('success', "Imported {$created} alumni. {$skipped} row(s) skipped.");
    }

    // ------------------------------------------------------------- internals

    protected function formData(): array
    {
        return [
            'courses' => Course::orderBy('course_name')->get(),
            'batches' => BatchYr::orderByDesc('batch_yrs')->get(),
            'categories' => Category::orderBy('category_name')->get(),
        ];
    }

    protected function validated(Request $request, ?Alumni $alumni = null): array
    {
        $unique = 'unique:alumni,email'.($alumni ? ",{$alumni->id}" : '');

        return $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'auxiliaryname' => ['nullable', 'string', 'max:50'],
            'birthdate' => ['nullable', 'date'],
            'civilstatus' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:50'],
            'addressline1' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'contactnumber' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', $unique],
            'studentid' => ['nullable', 'string', 'max:50'],
            'course' => ['nullable', 'exists:course,id'],
            'batch' => ['nullable', 'exists:batch_yr,id'],
            'work_status' => ['nullable', 'string', 'max:50'],
            'work_classification' => ['nullable', 'string', 'max:255'],
            'field_of_work' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
