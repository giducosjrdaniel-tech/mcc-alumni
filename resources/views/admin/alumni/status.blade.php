@extends('layouts.admin')

@section('title', 'Alumni Status')
@section('heading', 'Alumni Status')
@section('subheading', 'Employment tracking by batch, course and classification')

@section('content')
    <div class="row">
        @foreach (['Employed' => 'bg-green', 'Unemployed' => 'bg-red', 'Self-employed' => 'bg-aqua', 'Further Studies' => 'bg-yellow'] as $status => $colour)
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon {{ $colour }}"><i class="fa fa-briefcase"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $status }}</span>
                        <span class="info-box-number">{{ number_format($summary[$status] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="box box-primary">
        <div class="box-body">
            <form method="GET" class="row" style="margin-bottom:15px">
                <div class="col-md-3">
                    <input type="text" name="q" class="form-control" placeholder="Search…" value="{{ $filters['q'] ?? '' }}">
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
                            <option value="{{ $batch->id }}" @selected(($filters['batch'] ?? '') == $batch->id)>{{ $batch->batch_yrs }}</option>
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
                <div class="col-md-2">
                    <select name="work_classification" class="form-control">
                        <option value="">Any classification</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}"
                                @selected(($filters['work_classification'] ?? '') === $category->category_name)>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                </div>
            </form>

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Name</th><th>Course</th><th>Batch</th>
                        <th>Status</th><th>Classification</th><th>Company</th><th>Position</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alumni as $person)
                        <tr>
                            <td><a href="{{ route('admin.alumni.show', $person) }}">{{ $person->full_name }}</a></td>
                            <td>{{ $courses->firstWhere('id', $person->course)?->courCode ?? '—' }}</td>
                            <td>{{ $batches->firstWhere('id', $person->batch)?->batch_yrs ?? '—' }}</td>
                            <td>
                                <span class="label label-{{ $person->work_status === 'Employed' ? 'success' : 'default' }}">
                                    {{ $person->work_status ?: 'Unknown' }}
                                </span>
                            </td>
                            <td>{{ $person->work_classification ?: '—' }}</td>
                            <td>{{ $person->company ?: '—' }}</td>
                            <td>{{ $person->position ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No alumni match those filters.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $alumni->links() }}
        </div>
    </div>
@endsection
