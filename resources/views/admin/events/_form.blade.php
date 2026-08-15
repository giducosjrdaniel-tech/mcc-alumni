@php
    $record = $event ?? null;
    $invitedBatches = old('event_invited', $record?->event_invited ?? []);
    $invitedCourses = old('course_invited', $record?->course_invited ?? []);
@endphp

<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-body">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="event_title" class="form-control" required
                           value="{{ old('event_title', $record?->event_title) }}">
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Date *</label>
                        <input type="date" name="event_date" class="form-control" required
                               value="{{ old('event_date', $record?->event_date) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Venue</label>
                        <input type="text" name="event_venue" class="form-control"
                               value="{{ old('event_venue', $record?->event_venue) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Organizer</label>
                    <input type="text" name="event_author" class="form-control"
                           value="{{ old('event_author', $record?->event_author ?? auth('admin')->user()->full_name) }}">
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="event_description" id="editor" class="form-control" rows="10" required>{{ old('event_description', $record?->event_description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-info">
            <div class="box-header with-border"><h3 class="box-title">Cover Image</h3></div>
            <div class="box-body">
                @if ($record?->image_url)
                    <img src="{{ $record->image_url_full }}" class="img-responsive" style="margin-bottom:10px" alt="">
                @endif
                <input type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Audience</h3>
            </div>
            <div class="box-body">
                <p class="help-block">Leave both empty to invite every alumni.</p>

                <div class="form-group">
                    <label>Invited Batch Years</label>
                    <select name="event_invited[]" class="form-control select2" multiple style="width:100%">
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(in_array((string) $batch->id, array_map('strval', $invitedBatches), true))>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Invited Courses</label>
                    <select name="course_invited[]" class="form-control select2" multiple style="width:100%">
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(in_array((string) $course->id, array_map('strval', $invitedCourses), true))>
                                {{ $course->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="box-footer text-right">
                <a href="{{ route('admin.events.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>CKEDITOR.replace('editor');</script>
@endpush
