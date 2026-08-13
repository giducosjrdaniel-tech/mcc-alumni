<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of jobs
     */
    public function index()
    {
        $jobs = Job::active()->latest('posted_date')->paginate(15);
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Show job details
     */
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    /**
     * Show form for creating job
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store job in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|max:50',
            'salary_range' => 'nullable|string|max:100',
            'requirements' => 'nullable|string',
            'posted_date' => 'required|date',
            'deadline' => 'required|date',
            'status' => 'nullable|string|in:Active,Inactive',
        ]);

        Job::create($validated);

        return redirect()->route('jobs.index')->with('success', 'Job posted successfully.');
    }

    /**
     * Show form for editing job
     */
    public function edit(Job $job)
    {
        return view('jobs.edit', compact('job'));
    }

    /**
     * Update job in database
     */
    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'job_type' => 'nullable|string|max:50',
            'salary_range' => 'nullable|string|max:100',
            'requirements' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'nullable|string|in:Active,Inactive',
        ]);

        $job->update($validated);

        return redirect()->route('jobs.show', $job)->with('success', 'Job updated successfully.');
    }

    /**
     * Delete job
     */
    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully.');
    }

    /**
     * Get jobs by company
     */
    public function byCompany($company)
    {
        $jobs = Job::active()->byCompany($company)->latest('posted_date')->paginate(15);
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Get jobs by type
     */
    public function byType($type)
    {
        $jobs = Job::active()->byType($type)->latest('posted_date')->paginate(15);
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Get recent jobs
     */
    public function recent()
    {
        $jobs = Job::active()->recent(30)->paginate(15);
        return view('jobs.index', compact('jobs'));
    }
}
