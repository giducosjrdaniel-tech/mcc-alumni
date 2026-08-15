<h4 style="margin-top:0">Personal</h4>
<div class="row">
    <div class="col-sm-4 form-group">
        <label>First Name *</label>
        <input type="text" name="firstname" class="form-control" required value="{{ old('firstname', $alumni->firstname) }}">
    </div>
    <div class="col-sm-4 form-group">
        <label>Middle Name</label>
        <input type="text" name="middlename" class="form-control" value="{{ old('middlename', $alumni->middlename) }}">
    </div>
    <div class="col-sm-4 form-group">
        <label>Last Name *</label>
        <input type="text" name="lastname" class="form-control" required value="{{ old('lastname', $alumni->lastname) }}">
    </div>
    <div class="col-sm-3 form-group">
        <label>Suffix</label>
        <input type="text" name="auxiliaryname" class="form-control" value="{{ old('auxiliaryname', $alumni->auxiliaryname) }}">
    </div>
    <div class="col-sm-3 form-group">
        <label>Birthdate</label>
        <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $alumni->birthdate?->toDateString()) }}">
    </div>
    <div class="col-sm-3 form-group">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option value="">—</option>
            @foreach (['Male', 'Female', 'Prefer not to say'] as $option)
                <option value="{{ $option }}" @selected(old('gender', $alumni->gender) === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-3 form-group">
        <label>Civil Status</label>
        <select name="civilstatus" class="form-control">
            <option value="">—</option>
            @foreach (['Single', 'Married', 'Widowed', 'Separated'] as $option)
                <option value="{{ $option }}" @selected(old('civilstatus', $alumni->civilstatus) === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
</div>

<h4>Contact</h4>
<div class="row">
    <div class="col-sm-6 form-group">
        <label>Contact Number</label>
        <input type="text" name="contactnumber" class="form-control" value="{{ old('contactnumber', $alumni->contactnumber) }}">
    </div>
    <div class="col-sm-6 form-group">
        <label>Address</label>
        <input type="text" name="addressline1" class="form-control" value="{{ old('addressline1', $alumni->addressline1) }}">
    </div>
    <div class="col-sm-5 form-group">
        <label>City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $alumni->city) }}">
    </div>
    <div class="col-sm-4 form-group">
        <label>Province / State</label>
        <input type="text" name="state" class="form-control" value="{{ old('state', $alumni->state) }}">
    </div>
    <div class="col-sm-3 form-group">
        <label>ZIP</label>
        <input type="text" name="zipcode" class="form-control" value="{{ old('zipcode', $alumni->zipcode) }}">
    </div>
</div>

<h4>Academic</h4>
<div class="row">
    <div class="col-sm-6 form-group">
        <label>Course</label>
        <select name="course" class="form-control">
            <option value="">—</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(old('course', $alumni->course) == $course->id)>{{ $course->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6 form-group">
        <label>Batch Year</label>
        <select name="batch" class="form-control">
            <option value="">—</option>
            @foreach ($batches as $batch)
                <option value="{{ $batch->id }}" @selected(old('batch', $alumni->batch) == $batch->id)>{{ $batch->batch_yrs }}</option>
            @endforeach
        </select>
    </div>
</div>

<h4>Employment</h4>
<div class="row">
    <div class="col-sm-6 form-group">
        <label>Work Status *</label>
        <select name="work_status" class="form-control" required>
            <option value="">— Select —</option>
            @foreach (['Employed', 'Unemployed', 'Self-employed', 'Further Studies'] as $option)
                <option value="{{ $option }}" @selected(old('work_status', $alumni->work_status) === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6 form-group">
        <label>Work Classification</label>
        <select name="work_classification" class="form-control">
            <option value="">—</option>
            @foreach ($categories as $category)
                <option value="{{ $category->category_name }}"
                    @selected(old('work_classification', $alumni->work_classification) === $category->category_name)>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-4 form-group">
        <label>Field of Work</label>
        <input type="text" name="field_of_work" class="form-control" value="{{ old('field_of_work', $alumni->field_of_work) }}">
    </div>
    <div class="col-sm-4 form-group">
        <label>Company</label>
        <input type="text" name="company" class="form-control" value="{{ old('company', $alumni->company) }}">
    </div>
    <div class="col-sm-4 form-group">
        <label>Position</label>
        <input type="text" name="position" class="form-control" value="{{ old('position', $alumni->position) }}">
    </div>
</div>
