@extends('layouts.admin')

@section('title', 'Manage Alumni')
@section('heading', 'Manage Alumni')
@section('subheading', number_format($alumni->total()) . ' record(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Add Alumni
            </a>
            <a href="{{ route('admin.alumni.export', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel-o"></i> Export CSV
            </a>
            <a href="{{ route('admin.alumni.print', request()->query()) }}" target="_blank" class="btn btn-default btn-sm">
                <i class="fa fa-print"></i> Print
            </a>
            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#importModal">
                <i class="fa fa-upload"></i> Import CSV
            </button>
        </div>

        <div class="box-body">
            <form method="GET" class="row" style="margin-bottom:15px">
                <div class="col-md-3">
                    <input type="text" name="q" class="form-control" placeholder="Search name, email, ID…"
                           value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <select name="course" class="form-control">
                        <option value="">All courses</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(($filters['course'] ?? '') == $course->id)>
                                {{ $course->courCode ?: $course->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="batch" class="form-control">
                        <option value="">All batches</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(($filters['batch'] ?? '') == $batch->id)>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="work_status" class="form-control">
                        <option value="">Any status</option>
                        @foreach (['Employed', 'Unemployed', 'Self-employed', 'Further Studies'] as $status)
                            <option value="{{ $status }}" @selected(($filters['work_status'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                    <a href="{{ route('admin.alumni.index') }}" class="btn btn-default">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Batch</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumni as $person)
                            <tr>
                                <td>{{ $person->studentid ?: '—' }}</td>
                                <td>
                                    <img src="{{ $person->avatar_url }}" class="img-circle" width="28" height="28" alt="">
                                    {{ $person->full_name }}
                                </td>
                                <td>{{ $person->email }}</td>
                                <td>{{ $courses->firstWhere('id', $person->course)?->courCode ?? '—' }}</td>
                                <td>{{ $batches->firstWhere('id', $person->batch)?->batch_yrs ?? '—' }}</td>
                                <td>
                                    <span class="label label-{{ $person->work_status === 'Employed' ? 'success' : 'default' }}">
                                        {{ $person->work_status ?: 'Unknown' }}
                                    </span>
                                    @unless ($person->verified)
                                        <span class="label label-warning">Unclaimed</span>
                                    @endunless
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.alumni.show', $person) }}" class="btn btn-xs btn-default"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('admin.alumni.edit', $person) }}" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></a>
                                    <form method="POST" action="{{ route('admin.alumni.destroy', $person) }}" style="display:inline"
                                          data-confirm="Move {{ $person->full_name }} to trash?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No alumni match those filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $alumni->links() }}
        </div>
    </div>

    <div class="modal fade" id="importModal">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.alumni.import') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Import Alumni from CSV</h4>
                </div>
                <div class="modal-body">
                    <p class="text-muted">
                        The first row must be a header. Recognised columns include
                        <code>firstname</code>, <code>lastname</code>, <code>email</code>, <code>studentid</code>,
                        <code>course</code>, <code>batch</code>, <code>gender</code> and <code>contactnumber</code>.
                        Rows without a last name and email, or whose email already exists, are skipped.
                    </p>
                    <input type="file" name="file" accept=".csv,text/csv" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
@endsection
