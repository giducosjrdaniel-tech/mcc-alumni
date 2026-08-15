@extends('layouts.admin')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="box box-primary">
                @csrf @method('PUT')
                <div class="box-header with-border"><h3 class="box-title">Account Details</h3></div>
                <div class="box-body">
                    <div class="text-center" style="margin-bottom:15px">
                        <img src="{{ $admin->avatar_url }}" class="profile-user-img img-responsive img-circle" alt="Profile photo">
                    </div>

                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>First Name *</label>
                            <input type="text" name="firstname" class="form-control" required
                                   value="{{ old('firstname', $admin->firstname) }}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Last Name *</label>
                            <input type="text" name="lastname" class="form-control" required
                                   value="{{ old('lastname', $admin->lastname) }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="user" class="form-control" required value="{{ old('user', $admin->user) }}">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $admin->phone) }}">
                    </div>
                    <div class="form-group">
                        <label>Profile Photo</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="mfa" value="1" @checked(old('mfa', $admin->mfa))>
                            Require a second factor at sign-in
                        </label>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-primary">Save Profile</button></div>
            </form>
        </div>

        <div class="col-md-6">
            <form method="POST" action="{{ route('admin.profile.password') }}" class="box box-warning">
                @csrf @method('PUT')
                <div class="box-header with-border"><h3 class="box-title">Change Password</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Current Password *</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>New Password *</label>
                        <input type="password" name="password" class="form-control" required>
                        <p class="help-block">At least 8 characters.</p>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-warning">Change Password</button></div>
            </form>
        </div>
    </div>
@endsection
