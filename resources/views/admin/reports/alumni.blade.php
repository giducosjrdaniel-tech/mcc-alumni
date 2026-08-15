@extends('layouts.admin')

@section('title', 'Alumni Report')
@section('heading', 'Alumni Report')
@section('subheading', number_format($total) . ' record(s) in this selection')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Filters</h3>
            <div class="pull-right">
                <a href="{{ route('admin.reports.export', ['type' => 'alumni'] + request()->query()) }}" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel-o"></i> Export CSV
                </a>
                <a href="{{ route('admin.alumni.print', request()->query()) }}" target="_blank" class="btn btn-default btn-sm">
                    <i class="fa fa-print"></i> Print
                </a>
            </div>
        </div>
        <div class="box-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <input type="text" name="q" class="form-control" placeholder="Search…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <select name="course" class="form-control">
                        <option value="">All courses</option>
                        @foreach ($courses as $id => $name)
                            <option value="{{ $id }}" @selected(($filters['course'] ?? '') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="batch" class="form-control">
                        <option value="">All batches</option>
                        @foreach ($batches as $id => $year)
                            <option value="{{ $id }}" @selected(($filters['batch'] ?? '') == $id)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-control">
                        <option value="">Any gender</option>
                        @foreach (['Male', 'Female'] as $g)
                            <option value="{{ $g }}" @selected(($filters['gender'] ?? '') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="work_status" class="form-control">
                        <option value="">Any status</option>
                        @foreach (['Employed', 'Unemployed', 'Self-employed', 'Further Studies'] as $s)
                            <option value="{{ $s }}" @selected(($filters['work_status'] ?? '') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">By Course</h3></div>
                <div class="box-body"><canvas id="courseChart" height="140"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">By Batch Year</h3></div>
                <div class="box-body"><canvas id="batchChart" height="140"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border"><h3 class="box-title">By Gender</h3></div>
                <div class="box-body"><canvas id="genderChart" height="140"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border"><h3 class="box-title">By Employment Status</h3></div>
                <div class="box-body"><canvas id="statusChart" height="140"></canvas></div>
            </div>
        </div>
    </div>

    <div class="box box-default">
        <div class="box-header with-border"><h3 class="box-title">Records</h3></div>
        <div class="box-body table-responsive">
            <table class="table table-striped table-condensed">
                <thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Course</th><th>Batch</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($alumni as $person)
                        <tr>
                            <td>{{ $person->studentid }}</td>
                            <td>{{ $person->full_name }}</td>
                            <td>{{ $person->email }}</td>
                            <td>{{ $courses[$person->course] ?? '—' }}</td>
                            <td>{{ $batches[$person->batch] ?? '—' }}</td>
                            <td>{{ $person->work_status ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Nothing matches those filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $alumni->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const palette = ['#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef', '#d81b60', '#39cccc'];

        function makeChart(id, type, labels, values) {
            if (!labels.length) return;
            new Chart(document.getElementById(id), {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{ label: 'Alumni', data: values, backgroundColor: type === 'bar' ? '#3c8dbc' : palette }]
                },
                options: type === 'bar' ? { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } } : {}
            });
        }

        const courseNames = @json($courses);
        const batchNames = @json($batches);

        makeChart('courseChart', 'bar',
            Object.keys(@json($byCourse)).map(k => courseNames[k] || 'Unassigned'),
            Object.values(@json($byCourse)));

        makeChart('batchChart', 'bar',
            Object.keys(@json($byBatch)).map(k => batchNames[k] || 'Unassigned'),
            Object.values(@json($byBatch)));

        makeChart('genderChart', 'doughnut',
            Object.keys(@json($byGender)).map(k => k || 'Unspecified'),
            Object.values(@json($byGender)));

        makeChart('statusChart', 'doughnut',
            Object.keys(@json($byStatus)).map(k => k || 'Unknown'),
            Object.values(@json($byStatus)));
    </script>
@endpush
