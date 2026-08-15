@extends('layouts.portal')

@section('title', $survey->survey_title)

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <form method="POST" action="{{ route('portal.surveys.submit', $survey) }}" class="panel-card">
                @csrf
                <div class="head">{{ $survey->survey_title }}</div>
                <div class="body">
                    @if ($survey->survey_desc)
                        <p class="text-muted">{{ $survey->survey_desc }}</p>
                        <hr>
                    @endif

                    @forelse ($survey->questions as $index => $question)
                        <div class="form-group" style="margin-bottom:24px">
                            <label style="font-size:15px">
                                {{ $index + 1 }}. {{ $question->question }}
                            </label>

                            @switch ($question->type)
                                @case ('textarea')
                                    <textarea name="question_{{ $question->id }}" class="form-control" rows="4"></textarea>
                                    @break

                                @case ('radio')
                                    @foreach ($question->frm_option ?? [] as $option)
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="question_{{ $question->id }}" value="{{ $option }}">
                                                {{ $option }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @break

                                @case ('checkbox')
                                    @foreach ($question->frm_option ?? [] as $option)
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="question_{{ $question->id }}[]" value="{{ $option }}">
                                                {{ $option }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @break

                                @case ('select')
                                    <select name="question_{{ $question->id }}" class="form-control">
                                        <option value="">— Choose —</option>
                                        @foreach ($question->frm_option ?? [] as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    @break

                                @default
                                    <input type="text" name="question_{{ $question->id }}" class="form-control">
                            @endswitch
                        </div>
                    @empty
                        <p class="text-muted">This survey has no questions yet.</p>
                    @endforelse
                </div>

                <div class="body" style="border-top:1px solid #eef0f3;text-align:right">
                    <a href="{{ route('portal.surveys.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit Answers</button>
                </div>
            </form>
        </div>
    </div>
@endsection
