<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — MCC Alumni Tracker</title>
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">
    <style>
        body { background: linear-gradient(135deg, #1b3a5c, #2f6ea5); min-height: 100vh;
               display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; padding: 30px 0; }
        .auth-card { background: #fff; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,.25); padding: 32px; }
        .auth-card h2 { margin: 0 0 4px; font-weight: 700; color: #1b3a5c; }
        .auth-card .sub { color: #7a8794; margin-bottom: 24px; }
        .auth-foot { text-align: center; margin-top: 18px; color: #6c7a89; }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-@yield('width', '5') col-md-offset-@yield('offset', '3') col-sm-10 col-sm-offset-1">
                <div class="auth-card">
                    <div class="text-center" style="margin-bottom:18px">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="" height="56">
                    </div>

                    <h2>@yield('heading')</h2>
                    <p class="sub">@yield('subheading')</p>

                    @if (session('status'))
                        <div class="alert alert-info">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin:0;padding-left:18px">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('form')
                </div>

                <p class="auth-foot" style="color:#dbe6f2">
                    <a href="{{ route('home') }}" style="color:#dbe6f2">&larr; Back to the public site</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
