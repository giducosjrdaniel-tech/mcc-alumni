@extends('layouts.admin')

@section('title', 'Surveys')
@section('heading', 'Surveys')
@section('subheading', number_format($surveys->total()) . ' survey(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.surveys.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> New Survey</a>
            <form method="GET" class="pull-right form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr><th>Title</th><th>Window</th><th>Questions</th><th>Responses</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($surveys as $survey)
                        <tr>
                            <td>
                                <strong>{{ $survey->survey_title }}</strong>
                                <div class="text-muted small">{{ Str::limit(strip_tags($survey->survey_desc), 90) }}</div>
                            </td>
                            <td>
                                {{ $survey->survey_start ?: '—' }} → {{ $survey->survey_end ?: 'open' }}
                                <span class="label label-{{ $survey->isOpen() ? 'success' : 'default' }}">
                                    {{ $survey->isOpen() ? 'Open' : 'Closed' }}
                                </span>
                            </td>
                            <td>{{ $survey->questions_count }}</td>
                            <td>{{ $survey->logs_count }}</td>
                            <td class="text-right">
                                <a href="{{ route('admin.reports.surveys.detail', $survey) }}" class="btn btn-xs btn-success"><i class="fa fa-bar-chart"></i></a>
                                <a href="{{ route('admin.surveys.show', $survey) }}" class="btn btn-xs btn-default"><i class="fa fa-list"></i></a>
                                <a href="{{ route('admin.surveys.edit', $survey) }}" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.surveys.destroy', $survey) }}" style="display:inline"
                                      data-confirm="Move this survey to trash?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No surveys yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box-footer">{{ $surveys->links() }}</div>
    </div>
@endsection
