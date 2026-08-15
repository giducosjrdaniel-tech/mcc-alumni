@extends('layouts.admin')

@section('title', 'Job Offers')
@section('heading', 'Job Offers')
@section('subheading', number_format($jobs->total()) . ' posting(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Post Job</a>
            <form method="GET" class="pull-right form-inline">
                <select name="status" class="form-control input-sm">
                    <option value="">Any status</option>
                    <option value="Active" @selected(($filters['status'] ?? '') === 'Active')>Active</option>
                    <option value="Inactive" @selected(($filters['status'] ?? '') === 'Inactive')>Inactive</option>
                </select>
                <input type="text" name="q" class="form-control input-sm" placeholder="Search…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr><th style="width:60px">Logo</th><th>Position</th><th>Company</th><th>Location</th><th>Status</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        <tr>
                            <td><img src="{{ $job->logo_url_full }}" width="40" height="40" style="object-fit:cover" class="img-circle" alt=""></td>
                            <td>
                                <strong>{{ $job->job_title }}</strong>
                                <div class="text-muted small">{{ $job->work_time }} · {{ $job->salary_range }}</div>
                            </td>
                            <td>{{ $job->company_name }}</td>
                            <td>{{ $job->location ?: '—' }}</td>
                            <td>
                                <span class="label label-{{ $job->status === 'Active' ? 'success' : 'default' }}">{{ $job->status }}</span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('jobs.show', $job) }}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-eye"></i></a>
                                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" style="display:inline"
                                      data-confirm="Move this job to trash?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No job postings yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box-footer">{{ $jobs->links() }}</div>
    </div>
@endsection
