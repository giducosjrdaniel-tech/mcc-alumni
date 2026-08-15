@extends('layouts.admin')

@section('title', 'Analytics & Membership')
@section('heading', 'Analytics & Membership')

@section('content')
    <div class="row">
        @foreach ([
            ['Total Alumni', $membership['total'], 'bg-aqua'],
            ['Claimed Accounts', $membership['verified'], 'bg-green'],
            ['Completed Profiles', $membership['completed'], 'bg-yellow'],
        ] as [$label, $value, $colour])
            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon {{ $colour }}"><i class="fa fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $label }}</span>
                        <span class="info-box-number">{{ number_format($value) }}</span>
                        @if ($membership['total'] > 0)
                            <div class="progress"><div class="progress-bar" style="width:{{ round($value / $membership['total'] * 100) }}%"></div></div>
                            <span class="progress-description">{{ round($value / $membership['total'] * 100) }}% of all alumni</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Alumni by Graduation Year</h3></div>
                <div class="box-body"><canvas id="yearChart" height="110"></canvas></div>
            </div>

            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">Site Traffic</h3></div>
                <div class="box-body"><canvas id="trafficChart" height="110"></canvas></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="box box-success">
                <div class="box-header with-border"><h3 class="box-title">Employment Mix</h3></div>
                <div class="box-body"><canvas id="statusChart" height="200"></canvas></div>
            </div>

            <div class="box box-warning">
                <div class="box-header with-border"><h3 class="box-title">Top Locations</h3></div>
                <div class="box-body no-padding">
                    <table class="table table-condensed">
                        <tbody>
                            @forelse ($byCity as $city => $count)
                                <tr><td>{{ $city }}</td><td class="text-right"><b>{{ $count }}</b></td></tr>
                            @empty
                                <tr><td class="text-muted">No location data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-default">
        <div class="box-header with-border"><h3 class="box-title">Work Classification</h3></div>
        <div class="box-body">
            @php $classTotal = collect($byClassification)->sum() ?: 1; @endphp
            @forelse ($byClassification as $label => $count)
                <div style="margin-bottom:10px">
                    <div class="clearfix">
                        <span class="pull-left">{{ $label ?: 'Unclassified' }}</span>
                        <span class="pull-right"><b>{{ $count }}</b></span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar progress-bar-primary" style="width:{{ round($count / $classTotal * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No classification data yet.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const palette = ['#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef'];
        const byYear = @json($byYear);
        const byStatus = @json($byStatus);
        const visitors = @json($visitors);

        if (Object.keys(byYear).length) {
            new Chart(document.getElementById('yearChart'), {
                type: 'bar',
                data: {
                    labels: Object.keys(byYear),
                    datasets: [{ label: 'Graduates', data: Object.values(byYear), backgroundColor: '#3c8dbc' }]
                },
                options: { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
            });
        }

        if (Object.keys(byStatus).length) {
            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: Object.keys(byStatus).map(k => k || 'Unknown'),
                    datasets: [{ data: Object.values(byStatus), backgroundColor: palette }]
                }
            });
        }

        if (visitors.length) {
            new Chart(document.getElementById('trafficChart'), {
                type: 'line',
                data: {
                    labels: visitors.map(v => v.date),
                    datasets: [{
                        label: 'Visitors', data: visitors.map(v => v.count),
                        borderColor: '#00c0ef', backgroundColor: 'rgba(0,192,239,0.15)'
                    }]
                },
                options: { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
            });
        }
    </script>
@endpush
