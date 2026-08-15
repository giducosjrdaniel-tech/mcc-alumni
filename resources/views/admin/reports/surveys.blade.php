@extends('layouts.admin')

@section('title', 'Survey Report')
@section('heading', 'Survey Report')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.reports.export', 'surveys') }}" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel-o"></i> Export CSV
            </a>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Survey</th><th>Window</th><th>Questions</th><th>Responses</th><th class="text-right"></th></tr></thead>
                <tbody>
                    @forelse ($surveys as $survey)
                        <tr>
                            <td><strong>{{ $survey->survey_title }}</strong></td>
                            <td>{{ $survey->survey_start ?: '—' }} → {{ $survey->survey_end ?: 'open' }}</td>
                            <td>{{ $survey->questions_count }}</td>
                            <td><span class="badge bg-blue">{{ $survey->logs_count }}</span></td>
                            <td class="text-right">
                                <a href="{{ route('admin.reports.surveys.detail', $survey) }}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-bar-chart"></i> View Results
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No surveys yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $surveys->links() }}
        </div>
    </div>
@endsection
