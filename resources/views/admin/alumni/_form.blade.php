@php $person = $alumni ?? null; @endphp

<div class="row">
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Personal Details</h3></div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>First Name *</label>
                        <input type="text" name="firstname" class="form-control" required
                               value="{{ old('firstname', $person?->firstname) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Last Name *</label>
                        <input type="text" name="lastname" class="form-control" required
                               value="{{ old('lastname', $person?->lastname) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middlename" class="form-control"
                               value="{{ old('middlename', $person?->middlename) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Suffix</label>
                        <input type="text" name="auxiliaryname" class="form-control" placeholder="Jr., III"
                               value="{{ old('auxiliaryname', $person?->auxiliaryname) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Birthdate</label>
                        <input type="date" name="birthdate" class="form-control"
                               value="{{ old('birthdate', $person?->birthdate?->toDateString()) }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">—</option>
                            @foreach (['Male', 'Female', 'Prefer not to say'] as $option)
                                <option value="{{ $option }}" @selected(old('gender', $person?->gender) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Civil Status</label>
                        <select name="civilstatus" class="form-control">
                            <option value="">—</option>
                            @foreach (['Single', 'Married', 'Widowed', 'Separated'] as $option)
                                <option value="{{ $option }}" @selected(old('civilstatus', $person?->civilstatus) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Profile Photo</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Contact</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required
                           value="{{ old('email', $person?->email) }}">
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="contactnumber" class="form-control"
                           value="{{ old('contactnumber', $person?->contactnumber) }}">
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="addressline1" class="form-control"
                           value="{{ old('addressline1', $person?->addressline1) }}">
                </div>
                <div class="row">
                    <div class="col-sm-5 form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $person?->city) }}">
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Province / State</label>
                        <input type="text" name="state" class="form-control" value="{{ old('state', $person?->state) }}">
                    </div>
                    <div class="col-sm-3 form-group">
                        <label>ZIP</label>
                        <input type="text" name="zipcode" class="form-control" value="{{ old('zipcode', $person?->zipcode) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="box box-info">
            <div class="box-header with-border"><h3 class="box-title">Academic</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" name="studentid" class="form-control"
                           value="{{ old('studentid', $person?->studentid) }}">
                    <p class="help-block">Alumni use their last name plus this ID to claim their account.</p>
                </div>
                <div class="form-group">
                    <label>Course</label>
                    <select name="course" class="form-control select2" style="width:100%">
                        <option value="">—</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course', $person?->course) == $course->id)>
                                {{ $course->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Batch Year</label>
                    <select name="batch" class="form-control">
                        <option value="">—</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch', $person?->batch) == $batch->id)>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-header with-border"><h3 class="box-title">Employment</h3></div>
            <div class="box-body">
                <div class="form-group">
                    <label>Work Status</label>
                    <select name="work_status" class="form-control">
                        <option value="">—</option>
                        @foreach (['Employed', 'Unemployed', 'Self-employed', 'Further Studies'] as $option)
                            <option value="{{ $option }}" @selected(old('work_status', $person?->work_status) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Work Classification</label>
                    <select name="work_classification" class="form-control">
                        <option value="">—</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}"
                                @selected(old('work_classification', $person?->work_classification) === $category->category_name)>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Field of Work</label>
                    <input type="text" name="field_of_work" class="form-control"
                           value="{{ old('field_of_work', $person?->field_of_work) }}">
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="company" class="form-control" value="{{ old('company', $person?->company) }}">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="position" class="form-control" value="{{ old('position', $person?->position) }}">
                </div>
            </div>
        </div>

        <div class="box-footer text-right" style="background:transparent;border:0;padding-right:0">
            <a href="{{ route('admin.alumni.index') }}" class="btn btn-default">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        </div>
    </div>
</div>
