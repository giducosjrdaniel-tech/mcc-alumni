@extends('layouts.auth')

@section('title', 'Verify Email')
@section('heading', 'Check your email')
@section('subheading', 'Enter the 6-digit code we sent you, or use the link in the message')

@section('form')
    <form method="POST" action="{{ route('verification.code') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $email) }}">
        </div>

        <div class="form-group">
            <label>Verification Code</label>
            <input type="text" name="otp_code" class="form-control input-lg text-center" required
                   maxlength="6" inputmode="numeric" placeholder="000000"
                   style="letter-spacing:8px;font-weight:600">
            <p class="help-block">The code expires 15 minutes after it is sent.</p>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Verify</button>
    </form>

    <form method="POST" action="{{ route('verification.resend') }}" style="margin-top:14px">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="btn btn-link btn-block">Send a new code</button>
    </form>
@endsection
