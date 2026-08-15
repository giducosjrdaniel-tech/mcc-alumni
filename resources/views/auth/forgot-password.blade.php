@extends('layouts.auth')

@section('title', 'Forgot Password')
@section('heading', 'Forgot your password?')
@section('subheading', 'We will email you a link to set a new one')

@section('form')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
    </form>

    <p class="auth-foot"><a href="{{ route('login') }}">Back to sign in</a></p>
@endsection
