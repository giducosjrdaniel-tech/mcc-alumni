@extends('layouts.admin')

@section('title', 'Courses & Departments')
@section('heading', 'Courses & Departments')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Courses</h3></div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Code</th><th>Course</th><th>Department</th><th>Alumni</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td><span class="label label-primary">{{ $course->courCode ?: '—' }}</span></td>
                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $course->department ?: '—' }}</td>
                                    <td>{{ $course->alumni_count }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                              data-confirm="Remove this course?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted text-center">No courses yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $courses->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.courses.store') }}" class="box box-success">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Add Course</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Course Name *</label>
                        <input type="text" name="course_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Course Code</label>
                        <input type="text" name="courCode" class="form-control" placeholder="BSIT">
                    </div>
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" class="form-control">
                            <option value="">—</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->department_name }}">{{ $department->department_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-primary">Add Course</button></div>
            </form>

            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">Departments</h3></div>
                <div class="box-body">
                    <form method="POST" action="{{ route('admin.departments.store') }}" class="form-inline" style="margin-bottom:12px">
                        @csrf
                        <input type="text" name="department_name" class="form-control" placeholder="Department name" required>
                        <button class="btn btn-primary">Add</button>
                    </form>

                    <ul class="list-group">
                        @forelse ($departments as $department)
                            <li class="list-group-item">
                                {{ $department->department_name }}
                                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}"
                                      class="pull-right" data-confirm="Remove this department?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No departments yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
