@extends('layouts.auth')

@section('title', 'Claim Account')
@section('heading', 'Claim your account')
@section('subheading', 'Confirm your alumni record, then set a password')
@section('width', '6')
@section('offset', '3')

@section('form')
    <div class="alert alert-info">
        <i class="fa fa-info-circle"></i>
        Your record was created by the alumni office. Enter your last name and student ID exactly as the
        college has them on file, and we will email you a verification code.
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="row">
            <div class="col-sm-6 form-group">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" required autofocus value="{{ old('lastname') }}">
            </div>
            <div class="col-sm-6 form-group">
                <label>Student ID</label>
                <input type="text" name="studentid" class="form-control" required value="{{ old('studentid') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            <p class="help-block">The verification code goes here, and this becomes your sign-in address.</p>
        </div>

        <div class="row">
            <div class="col-sm-6 form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                <p class="help-block">At least 8 characters.</p>
            </div>
            <div class="col-sm-6 form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Claim Account</button>
    </form>

    <p class="auth-foot">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
