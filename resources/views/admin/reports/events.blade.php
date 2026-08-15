@extends('layouts.admin')

@section('title', 'Event Participation')
@section('heading', 'Event Participation Report')
@section('subheading', number_format($totalParticipation) . ' total RSVP(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <form method="GET" class="form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search events…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
            <a href="{{ route('admin.reports.export', 'events') }}" class="btn btn-success btn-sm pull-right">
                <i class="fa fa-file-excel-o"></i> Export CSV
            </a>
        </div>

        <div class="box-body">
            <canvas id="participationChart" height="90"></canvas>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Event</th><th>Date</th><th>Venue</th><th class="text-right">Participants</th></tr></thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td><strong>{{ $event->event_title }}</strong></td>
                            <td>{{ $event->event_date }}</td>
                            <td>{{ $event->event_venue ?: '—' }}</td>
                            <td class="text-right"><span class="badge bg-green">{{ $event->participations_count }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No events found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $events->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const events = @json($events->map(fn ($e) => ['label' => $e->event_title, 'total' => $e->participations_count])->values());

        if (events.length) {
            new Chart(document.getElementById('participationChart'), {
                type: 'bar',
                data: {
                    labels: events.map(e => e.label),
                    datasets: [{ label: 'Participants', data: events.map(e => e.total), backgroundColor: '#00a65a' }]
                },
                options: { scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
            });
        }
    </script>
@endpush
