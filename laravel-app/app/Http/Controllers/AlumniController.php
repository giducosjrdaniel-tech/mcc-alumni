<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    /**
     * Display a listing of alumni
     */
    public function index()
    {
        $alumni = Alumni::paginate(15);
        return view('alumni.index', compact('alumni'));
    }

    /**
     * Show alumni profile
     */
    public function show(Alumni $alumni)
    {
        return view('alumni.show', compact('alumni'));
    }

    /**
     * Show form for creating alumni
     */
    public function create()
    {
        return view('alumni.create');
    }

    /**
     * Store alumni in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:alumni',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:50',
            'batch' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'course' => 'nullable|string|max:100',
            'graduation_year' => 'nullable|integer|min:1900|max:' . date('Y'),
        ]);

        Alumni::create($validated);

        return redirect()->route('alumni.index')->with('success', 'Alumni created successfully.');
    }

    /**
     * Show form for editing alumni
     */
    public function edit(Alumni $alumni)
    {
        return view('alumni.edit', compact('alumni'));
    }

    /**
     * Update alumni in database
     */
    public function update(Request $request, Alumni $alumni)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:alumni,email,' . $alumni->id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'employment_status' => 'nullable|string|max:50',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'field_of_work' => 'nullable|string|max:255',
        ]);

        $alumni->update($validated);

        return redirect()->route('alumni.show', $alumni)->with('success', 'Alumni updated successfully.');
    }

    /**
     * Delete alumni
     */
    public function destroy(Alumni $alumni)
    {
        $alumni->delete();
        return redirect()->route('alumni.index')->with('success', 'Alumni deleted successfully.');
    }

    /**
     * Search alumni
     */
    public function search(Request $request)
    {
        $query = Alumni::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('batch')) {
            $query->where('batch', $request->batch);
        }

        if ($request->filled('employment_status')) {
            $query->where('employment_status', $request->employment_status);
        }

        $alumni = $query->paginate(15);
        return view('alumni.index', compact('alumni'));
    }

    /**
     * Get analytics
     */
    public function analytics()
    {
        $totalAlumni = Alumni::count();
        $employed = Alumni::where('employment_status', 'Employed')->count();
        $unemployed = Alumni::where('employment_status', 'Unemployed')->count();
        $byDepartment = Alumni::groupBy('department')->selectRaw('department, count(*) as count')->get();
        $byBatch = Alumni::groupBy('batch')->selectRaw('batch, count(*) as count')->get();

        return view('alumni.analytics', compact([
            'totalAlumni',
            'employed',
            'unemployed',
            'byDepartment',
            'byBatch'
        ]));
    }
}
