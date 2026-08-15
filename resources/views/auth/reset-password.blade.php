@extends('layouts.auth')

@section('title', 'Reset Password')
@section('heading', 'Set a new password')
@section('subheading', 'Choose something you have not used before')

@section('form')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', request('email')) }}">
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
            <p class="help-block">At least 8 characters.</p>
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
    </form>
@endsection
