@php $admin = auth('admin')->user(); @endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Locked — MCC Alumni Tracker</title>
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
</head>

<body class="hold-transition lockscreen">
    <div class="lockscreen-wrapper">
        <div class="lockscreen-logo">
            <b>MCC</b> Alumni Tracker
        </div>

        <div class="lockscreen-name">{{ $admin->full_name }}</div>

        <div class="lockscreen-item">
            <div class="lockscreen-image">
                <img src="{{ $admin->avatar_url }}" alt="Profile photo">
            </div>

            <form method="POST" action="{{ route('admin.lock.release') }}" class="lockscreen-credentials">
                @csrf
                <div class="input-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required autofocus>
                    <div class="input-group-btn">
                        <button type="submit" class="btn"><i class="fa fa-arrow-right text-muted"></i></button>
                    </div>
                </div>
            </form>
        </div>

        @if ($errors->any())
            <div class="help-block text-center text-danger">{{ $errors->first() }}</div>
        @endif

        <div class="help-block text-center">Enter your password to continue.</div>

        <div class="text-center">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-link">Sign in as a different user</button>
            </form>
        </div>
    </div>
</body>

</html>
