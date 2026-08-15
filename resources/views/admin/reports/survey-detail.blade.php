@extends('layouts.admin')

@section('title', 'Survey Results')
@section('heading', $survey->survey_title)
@section('subheading', $respondents->count() . ' respondent(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.reports.surveys') }}" class="btn btn-default btn-sm">
                <i class="fa fa-arrow-left"></i> Back to surveys
            </a>
        </div>
        <div class="box-body">
            <p class="text-muted">{{ $survey->survey_desc }}</p>
        </div>
    </div>

    @foreach ($results as $index => $result)
        @php $question = $result['question']; @endphp
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{{ $index + 1 }}. {{ $question->question }}</h3>
                <span class="label label-default pull-right">{{ \App\Models\Question::TYPES[$question->type] ?? $question->type }}</span>
            </div>
            <div class="box-body">
                @if ($result['tally'])
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="chart{{ $question->id }}" height="180"></canvas>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-condensed">
                                <tbody>
                                    @php $sum = array_sum($result['tally']) ?: 1; @endphp
                                    @foreach ($result['tally'] as $option => $count)
                                        <tr>
                                            <td>{{ $option }}</td>
                                            <td style="width:55%">
                                                <div class="progress progress-xs" style="margin:0">
                                                    <div class="progress-bar progress-bar-primary"
                                                         style="width: {{ round($count / $sum * 100) }}%"></div>
                                                </div>
                                            </td>
                                            <td class="text-right"><b>{{ $count }}</b></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    @forelse ($result['responses'] as $answer)
                        <blockquote style="font-size:14px;border-left-color:#3c8dbc">
                            {{ $answer->display_value }}
                            <footer>{{ $answer->alumni?->full_name ?? 'Unknown alumni' }} — {{ $answer->date_created }}</footer>
                        </blockquote>
                    @empty
                        <p class="text-muted">No responses to this question yet.</p>
                    @endforelse
                @endif
            </div>
        </div>
    @endforeach

    <div class="box box-default">
        <div class="box-header with-border"><h3 class="box-title">Respondents</h3></div>
        <div class="box-body table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Alumni</th><th>Completed</th></tr></thead>
                <tbody>
                    @forelse ($respondents as $log)
                        <tr>
                            <td>{{ $log->alumni?->full_name ?? 'Unknown' }}</td>
                            <td>{{ $log->completion_date }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-muted text-center">Nobody has completed this survey yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const palette = ['#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef', '#d81b60', '#39cccc'];

        @foreach ($results as $result)
            @if ($result['tally'])
                new Chart(document.getElementById('chart{{ $result['question']->id }}'), {
                    type: 'pie',
                    data: {
                        labels: @json(array_keys($result['tally'])),
                        datasets: [{ data: @json(array_values($result['tally'])), backgroundColor: palette }]
                    }
                });
            @endif
        @endforeach
    </script>
@endpush
