@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Overview of the alumni community')

@section('content')
    <div class="row">
        @foreach ([
            ['Alumni', $stats['alumni'], 'fa-graduation-cap', 'bg-aqua', route('admin.alumni.index')],
            ['Active Jobs', $stats['jobs'], 'fa-briefcase', 'bg-green', route('admin.jobs.index')],
            ['Events', $stats['events'], 'fa-calendar', 'bg-yellow', route('admin.events.index')],
            ['News', $stats['news'], 'fa-newspaper-o', 'bg-red', route('admin.news.index')],
        ] as [$label, $value, $icon, $colour, $link])
            <div class="col-lg-3 col-xs-6">
                <div class="small-box {{ $colour }}">
                    <div class="inner">
                        <h3>{{ number_format($value) }}</h3>
                        <p>{{ $label }}</p>
                    </div>
                    <div class="icon"><i class="fa {{ $icon }}"></i></div>
                    <a href="{{ $link }}" class="small-box-footer">Manage <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Alumni per Course</h3>
                    <form method="GET" class="pull-right" style="margin-top:-5px">
                        <select name="batch" class="form-control input-sm" onchange="this.form.submit()">
                            <option value="">All batch years</option>
                            @foreach ($batches as $batch)
                                <option value="{{ $batch->id }}" @selected((string) $selectedBatch === (string) $batch->id)>
                                    {{ $batch->batch_yrs }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="box-body">
                    <canvas id="courseChart" height="110"></canvas>
                </div>
            </div>

            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">Site Visitors (last 30 days)</h3></div>
                <div class="box-body"><canvas id="visitorChart" height="90"></canvas></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="box box-success">
                <div class="box-header with-border"><h3 class="box-title">Employment Status</h3></div>
                <div class="box-body">
                    <canvas id="employmentChart" height="180"></canvas>
                    <ul class="list-unstyled" style="margin-top:15px">
                        <li><i class="fa fa-circle text-green"></i> Employed — <b>{{ number_format($employed) }}</b></li>
                        <li><i class="fa fa-circle text-red"></i> Unemployed — <b>{{ number_format($unemployed) }}</b></li>
                    </ul>
                </div>
            </div>

            <div class="box box-default">
                <div class="box-header with-border"><h3 class="box-title">Recently Added Alumni</h3></div>
                <ul class="list-group list-group-unbordered">
                    @forelse ($recentAlumni as $person)
                        <li class="list-group-item">
                            <img src="{{ $person->avatar_url }}" class="img-circle" width="30" height="30" alt="">
                            <a href="{{ route('admin.alumni.show', $person) }}">{{ $person->full_name }}</a>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No alumni yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const courseData = @json($courseChart);
        const visitorData = @json($visitors);

        new Chart(document.getElementById('courseChart'), {
            type: 'bar',
            data: {
                labels: courseData.map(c => c.label),
                datasets: [{ label: 'Alumni', data: courseData.map(c => c.total), backgroundColor: '#3c8dbc' }]
            },
            options: { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
        });

        new Chart(document.getElementById('employmentChart'), {
            type: 'doughnut',
            data: {
                labels: ['Employed', 'Unemployed'],
                datasets: [{ data: [{{ $employed }}, {{ $unemployed }}], backgroundColor: ['#00a65a', '#dd4b39'] }]
            }
        });

        new Chart(document.getElementById('visitorChart'), {
            type: 'line',
            data: {
                labels: visitorData.map(v => v.date),
                datasets: [{
                    label: 'Visitors',
                    data: visitorData.map(v => v.count),
                    borderColor: '#00c0ef',
                    backgroundColor: 'rgba(0,192,239,0.15)'
                }]
            },
            options: { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
        });
    </script>
@endpush
