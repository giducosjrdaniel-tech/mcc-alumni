@extends('layouts.admin')

@section('title', 'Survey Questions')
@section('heading', $survey->survey_title)
@section('subheading', 'Question builder')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Questions ({{ $survey->questions->count() }})</h3>
                    <a href="{{ route('admin.surveys.index') }}" class="btn btn-default btn-xs pull-right">Back to surveys</a>
                </div>
                <div class="box-body">
                    @forelse ($survey->questions as $index => $question)
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>{{ $index + 1 }}.</strong> {{ $question->question }}
                                <span class="label label-info pull-right">{{ \App\Models\Question::TYPES[$question->type] ?? $question->type }}</span>
                            </div>
                            <div class="panel-body">
                                @if ($question->frm_option)
                                    <ul class="list-inline" style="margin-bottom:8px">
                                        @foreach ($question->frm_option as $option)
                                            <li><span class="label label-default">{{ $option }}</span></li>
                                        @endforeach
                                    </ul>
                                @endif

                                <form method="POST" action="{{ route('admin.questions.destroy', $question) }}"
                                      data-confirm="Delete this question? Any answers to it are deleted too.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No questions yet. Add the first one on the right.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.surveys.questions.store', $survey) }}" class="box box-success">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Add Question</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Question *</label>
                        <textarea name="question" class="form-control" rows="3" required>{{ old('question') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Type *</label>
                        <select name="type" id="questionType" class="form-control" required>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" id="optionsGroup" style="display:none">
                        <label>Choices</label>
                        <div id="optionList">
                            @for ($i = 0; $i < 4; $i++)
                                <input type="text" name="frm_option[]" class="form-control" style="margin-bottom:6px"
                                       placeholder="Choice {{ $i + 1 }}">
                            @endfor
                        </div>
                        <button type="button" class="btn btn-xs btn-default" id="addOption">
                            <i class="fa fa-plus"></i> Add choice
                        </button>
                    </div>
                </div>
                <div class="box-footer text-right">
                    <button type="submit" class="btn btn-primary">Add Question</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Choices only apply to the multiple-choice question types.
        function syncOptionsVisibility() {
            const type = document.getElementById('questionType').value;
            const needsOptions = ['radio', 'checkbox', 'select'].includes(type);
            document.getElementById('optionsGroup').style.display = needsOptions ? 'block' : 'none';
        }

        document.getElementById('questionType').addEventListener('change', syncOptionsVisibility);
        syncOptionsVisibility();

        document.getElementById('addOption').addEventListener('click', function () {
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'frm_option[]';
            input.className = 'form-control';
            input.style.marginBottom = '6px';
            input.placeholder = 'Another choice';
            document.getElementById('optionList').appendChild(input);
        });
    </script>
@endpush
