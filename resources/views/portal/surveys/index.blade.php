@extends('layouts.portal')

@section('title', 'Surveys')

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel-card">
                <div class="head">Surveys for you</div>
                <div class="body">
                    @forelse ($surveys as $survey)
                        @php $done = in_array($survey->id, $completed); @endphp
                        <div style="border-bottom:1px solid #eef0f3;padding:14px 0">
                            <div class="clearfix">
                                <div class="pull-left" style="max-width:75%">
                                    <h4 style="margin:0 0 4px;font-size:16px">{{ $survey->survey_title }}</h4>
                                    <p class="text-muted small" style="margin:0 0 4px">
                                        {{ $survey->questions_count }} question(s)
                                        @if ($survey->survey_end) · closes {{ $survey->survey_end }} @endif
                                    </p>
                                    <p style="margin:0">{{ Str::limit(strip_tags($survey->survey_desc), 140) }}</p>
                                </div>
                                <div class="pull-right">
                                    @if ($done)
                                        <span class="label label-success"><i class="fa fa-check"></i> Completed</span>
                                    @elseif (! $survey->isOpen())
                                        <span class="label label-default">Closed</span>
                                    @else
                                        <a href="{{ route('portal.surveys.show', $survey) }}" class="btn btn-primary btn-sm">Answer</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">There are no surveys for your batch or course right now.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
