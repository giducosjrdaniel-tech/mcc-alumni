@extends('layouts.auth')

@section('title', 'Sign In')
@section('heading', 'Welcome back')
@section('subheading', 'Sign in to the alumni portal')

@section('form')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>

        <div class="checkbox">
            <label><input type="checkbox" name="remember"> Keep me signed in</label>
            <a href="{{ route('password.request') }}" class="pull-right">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top:10px">Sign In</button>
    </form>

    <p class="auth-foot">
        Haven't claimed your account yet?
        <a href="{{ route('register') }}">Claim it here</a>
    </p>
@endsection
