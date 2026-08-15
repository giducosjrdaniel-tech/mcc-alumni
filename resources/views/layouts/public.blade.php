<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') — MCC Alumni Tracker</title>

    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/homepage/css/style.css') }}">

    <style>
        body { font-family: 'Source Sans Pro', 'Segoe UI', sans-serif; color: #33383e; }
        .site-nav { background: #1b3a5c; border: 0; border-radius: 0; margin-bottom: 0; }
        .site-nav .navbar-brand,
        .site-nav .navbar-nav > li > a { color: #eaf1f8; }
        .site-nav .navbar-nav > li > a:hover,
        .site-nav .navbar-nav > .active > a { background: #16304c; color: #fff; }
        .hero { background: linear-gradient(135deg, #1b3a5c, #2f6ea5); color: #fff; padding: 72px 0; }
        .hero h1 { font-weight: 700; margin-bottom: 12px; }
        .stat-strip { background: #f5f7fa; padding: 28px 0; border-bottom: 1px solid #e3e8ee; }
        .stat-strip .num { font-size: 30px; font-weight: 700; color: #1b3a5c; }
        .section { padding: 48px 0; }
        .section-title { margin-bottom: 26px; }
        .section-title h2 { margin: 0 0 6px; font-weight: 700; }
        .card-tile { background: #fff; border: 1px solid #e3e8ee; border-radius: 4px; overflow: hidden; height: 100%; margin-bottom: 24px; }
        .card-tile img { width: 100%; height: 170px; object-fit: cover; }
        .card-tile .body { padding: 14px 16px; }
        .card-tile h4 { margin: 0 0 6px; font-size: 16px; font-weight: 600; }
        .site-footer { background: #16304c; color: #b8c7d8; padding: 36px 0 24px; margin-top: 40px; }
        .site-footer a { color: #dbe6f2; }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-default site-nav">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#siteNav">
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="{{ route('home') }}">
                    <strong>MCC</strong> Alumni
                </a>
            </div>

            <div class="collapse navbar-collapse" id="siteNav">
                <ul class="nav navbar-nav">
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                    <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About</a></li>
                    <li class="{{ request()->routeIs('news.*') ? 'active' : '' }}"><a href="{{ route('news.index') }}">News</a></li>
                    <li class="{{ request()->routeIs('events.*') ? 'active' : '' }}"><a href="{{ route('events.index') }}">Events</a></li>
                    <li class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}"><a href="{{ route('jobs.index') }}">Careers</a></li>
                    <li class="{{ request()->routeIs('gallery.*') ? 'active' : '' }}"><a href="{{ route('gallery.index') }}">Gallery</a></li>
                    <li class="{{ request()->routeIs('courses') ? 'active' : '' }}"><a href="{{ route('courses') }}">Courses</a></li>
                    <li class="{{ request()->routeIs('directory.*') ? 'active' : '' }}"><a href="{{ route('directory.index') }}">Alumni</a></li>
                </ul>

                <ul class="nav navbar-nav navbar-right">
                    @auth
                        <li><a href="{{ route('portal.feed') }}"><i class="fa fa-user-circle"></i> My Portal</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Sign In</a></li>
                        <li><a href="{{ route('register') }}"><i class="fa fa-user-plus"></i> Claim Account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container" style="margin-top:16px">
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container" style="margin-top:16px">
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <h4 style="color:#fff;margin-top:0">Madridejos Community College Alumni Tracker</h4>
                    <p>Keeping graduates connected to the college and to each other — news, events, careers and community.</p>
                </div>
                <div class="col-md-3">
                    <h5 style="color:#fff">Explore</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('news.index') }}">News</a></li>
                        <li><a href="{{ route('events.index') }}">Events</a></li>
                        <li><a href="{{ route('jobs.index') }}">Careers</a></li>
                        <li><a href="{{ route('directory.index') }}">Alumni Directory</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 style="color:#fff">Get in touch</h5>
                    <p><i class="fa fa-map-marker"></i> Daet, Camarines Norte, Philippines</p>
                    <p><a href="{{ route('admin.login') }}"><i class="fa fa-lock"></i> Administrator sign in</a></p>
                </div>
            </div>
            <hr style="border-color:#2a4b6d">
            <p class="text-center" style="margin:0">&copy; {{ date('Y') }} Madridejos Community College. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('assets/bower_components/datepicker/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
