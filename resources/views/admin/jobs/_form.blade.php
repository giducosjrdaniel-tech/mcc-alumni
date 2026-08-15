@php $record = $job ?? null; @endphp

<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Job Title *</label>
                        <input type="text" name="job_title" class="form-control" required
                               value="{{ old('job_title', $record?->job_title) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Company *</label>
                        <input type="text" name="company_name" class="form-control" required
                               value="{{ old('company_name', $record?->company_name) }}">
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $record?->location) }}">
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Work Time</label>
                        <select name="work_time" class="form-control">
                            <option value="">—</option>
                            @foreach (['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $option)
                                <option value="{{ $option }}" @selected(old('work_time', $record?->work_time) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Salary Range</label>
                        <input type="text" name="salary_range" class="form-control" placeholder="₱25,000 – ₱35,000"
                               value="{{ old('salary_range', $record?->salary_range) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="job_description" id="editor" class="form-control" rows="8" required>{{ old('job_description', $record?->job_description) }}</textarea>
                </div>
                <div class="form-group">
                    <label>About the Role</label>
                    <textarea name="about_the_role" class="form-control" rows="4">{{ old('about_the_role', $record?->about_the_role) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Required Expertise</label>
                    <textarea name="expertise_specification" class="form-control" rows="4">{{ old('expertise_specification', $record?->expertise_specification) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="box box-info">
            <div class="box-body">
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        @foreach (['Active', 'Inactive'] as $option)
                            <option value="{{ $option }}" @selected(old('status', $record?->status ?? 'Active') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="job_categories" class="form-control">
                        <option value="">—</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}"
                                @selected(old('job_categories', $record?->job_categories) === $category->category_name)>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Company Logo</label>
                    @if ($record?->logo_path)
                        <img src="{{ $record->logo_url_full }}" class="img-responsive" style="max-height:80px;margin-bottom:8px" alt="">
                    @endif
                    <input type="file" name="logo" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Banner Image</label>
                    @if ($record?->image_path)
                        <img src="{{ $record->image_url_full }}" class="img-responsive" style="margin-bottom:8px" alt="">
                    @endif
                    <input type="file" name="image" accept="image/*">
                </div>
            </div>
            <div class="box-footer text-right">
                <a href="{{ route('admin.jobs.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>CKEDITOR.replace('editor');</script>
@endpush
