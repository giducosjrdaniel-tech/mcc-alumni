@php
    $record = $survey ?? null;
    $selectedBatches = old('survey_batch', $record?->survey_batch ?? []);
    $selectedCourses = old('survey_courses', $record?->survey_courses ?? []);
@endphp

<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-body">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="survey_title" class="form-control" required
                           value="{{ old('survey_title', $record?->survey_title) }}">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="survey_desc" class="form-control" rows="6">{{ old('survey_desc', $record?->survey_desc) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Opens</label>
                        <input type="date" name="survey_start" class="form-control"
                               value="{{ old('survey_start', $record?->survey_start) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Closes</label>
                        <input type="date" name="survey_end" class="form-control"
                               value="{{ old('survey_end', $record?->survey_end) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-warning">
            <div class="box-header with-border"><h3 class="box-title">Audience</h3></div>
            <div class="box-body">
                <p class="help-block">Leave both empty to send to every alumni.</p>
                <div class="form-group">
                    <label>Batch Years</label>
                    <select name="survey_batch[]" class="form-control select2" multiple style="width:100%">
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(in_array((string) $batch->id, array_map('strval', $selectedBatches), true))>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Courses</label>
                    <select name="survey_courses[]" class="form-control select2" multiple style="width:100%">
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(in_array((string) $course->id, array_map('strval', $selectedCourses), true))>
                                {{ $course->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="box-footer text-right">
                <a href="{{ route('admin.surveys.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
            </div>
        </div>
    </div>
</div>
