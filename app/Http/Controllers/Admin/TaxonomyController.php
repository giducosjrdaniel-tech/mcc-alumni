<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatchYr;
use App\Models\Category;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The small reference lists: courses, departments, batch years and the work
 * classification categories. Each is a flat table maintained from a modal.
 */
class TaxonomyController extends Controller
{
    // --------------------------------------------------------------- courses

    public function index(): View
    {
        return view('admin.taxonomy.courses', [
            'courses' => Course::withCount('alumni')->orderBy('course_name')->paginate(20),
            'departments' => Department::orderBy('department_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Course::create($this->validatedCourse($request));

        return back()->with('success', 'Course added.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validatedCourse($request));

        return back()->with('success', 'Course updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->alumni()->exists()) {
            return back()->withErrors(['course' => 'That course still has alumni assigned to it.']);
        }

        $course->delete();

        return back()->with('success', 'Course removed.');
    }

    protected function validatedCourse(Request $request): array
    {
        return $request->validate([
            'course_name' => ['required', 'string', 'max:255'],
            'courCode' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:255'],
        ]);
    }

    // ----------------------------------------------------------- departments

    public function storeDepartment(Request $request): RedirectResponse
    {
        Department::create($request->validate([
            'department_name' => ['required', 'string', 'max:255'],
        ]));

        return back()->with('success', 'Department added.');
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        $department->delete();

        return back()->with('success', 'Department removed.');
    }

    // --------------------------------------------------------------- batches

    public function batches(): View
    {
        return view('admin.taxonomy.batches', [
            'batches' => BatchYr::withCount('alumni')->orderByDesc('batch_yrs')->paginate(20),
        ]);
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        BatchYr::create($request->validate([
            'batch_yrs' => ['required', 'string', 'max:20', 'unique:batch_yr,batch_yrs'],
        ]));

        return back()->with('success', 'Batch year added.');
    }

    public function destroyBatch(BatchYr $batch): RedirectResponse
    {
        if ($batch->alumni()->exists()) {
            return back()->withErrors(['batch' => 'That batch year still has alumni assigned to it.']);
        }

        $batch->delete();

        return back()->with('success', 'Batch year removed.');
    }

    // ------------------------------------------------------------ categories

    public function categories(): View
    {
        return view('admin.taxonomy.categories', [
            'categories' => Category::orderBy('category_name')->paginate(20),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        Category::create($request->validate([
            'category_name' => ['required', 'string', 'max:255'],
        ]));

        return back()->with('success', 'Category added.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validate([
            'category_name' => ['required', 'string', 'max:255'],
        ]));

        return back()->with('success', 'Category updated.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Category removed.');
    }
}
