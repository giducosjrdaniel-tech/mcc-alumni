@php $me = auth()->user(); @endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Feed') — MCC Alumni Portal</title>

    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">

    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; color: #1c1e21; }
        .portal-nav { background: #1b3a5c; border: 0; border-radius: 0; margin-bottom: 20px; }
        .portal-nav .navbar-brand, .portal-nav .navbar-nav > li > a { color: #eaf1f8; }
        .portal-nav .navbar-nav > li > a:hover, .portal-nav .navbar-nav > .active > a { background: #16304c; color: #fff; }
        .panel-card { background: #fff; border: 1px solid #dde1e7; border-radius: 6px; margin-bottom: 18px; }
        .panel-card .head { padding: 12px 16px; border-bottom: 1px solid #eef0f3; font-weight: 600; }
        .panel-card .body { padding: 16px; }
        .post-img { width: 100%; max-height: 380px; object-fit: cover; }
        .avatar { border-radius: 50%; object-fit: cover; }
        .comment { display: flex; gap: 10px; margin-bottom: 12px; }
        .comment .bubble { background: #f0f2f5; border-radius: 14px; padding: 8px 12px; flex: 1; }
        .comment .bubble .who { font-weight: 600; font-size: 13px; }
        .reply-list { margin-left: 44px; }
        .badge-dot { position: absolute; top: 8px; right: 4px; background: #e0245e; color: #fff;
                     border-radius: 10px; font-size: 10px; padding: 1px 5px; }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-default portal-nav">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#portalNav">
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="{{ route('portal.feed') }}"><strong>MCC</strong> Portal</a>
            </div>

            <div class="collapse navbar-collapse" id="portalNav">
                <ul class="nav navbar-nav">
                    <li class="{{ request()->routeIs('portal.feed') ? 'active' : '' }}"><a href="{{ route('portal.feed') }}"><i class="fa fa-home"></i> Feed</a></li>
                    <li class="{{ request()->routeIs('portal.forum.*') ? 'active' : '' }}"><a href="{{ route('portal.forum.index') }}"><i class="fa fa-comments"></i> Forum</a></li>
                    <li class="{{ request()->routeIs('portal.surveys.*') ? 'active' : '' }}"><a href="{{ route('portal.surveys.index') }}"><i class="fa fa-check-square-o"></i> Surveys</a></li>
                    <li class="{{ request()->routeIs('portal.gallery.*') ? 'active' : '' }}"><a href="{{ route('portal.gallery.index') }}"><i class="fa fa-picture-o"></i> Gallery</a></li>
                    <li style="position:relative" class="{{ request()->routeIs('portal.messages.*') ? 'active' : '' }}">
                        <a href="{{ route('portal.messages.index') }}"><i class="fa fa-envelope"></i> Messages
                            <span class="badge-dot" id="msgBadge" style="display:none">0</span>
                        </a>
                    </li>
                    <li style="position:relative" class="{{ request()->routeIs('portal.notifications.*') ? 'active' : '' }}">
                        <a href="{{ route('portal.notifications.index') }}"><i class="fa fa-bell"></i> Alerts
                            <span class="badge-dot" id="notifBadge" style="display:none">0</span>
                        </a>
                    </li>
                </ul>

                <form class="navbar-form navbar-left" action="{{ route('portal.search') }}" method="GET">
                    <div class="form-group">
                        <input type="text" name="q" class="form-control" placeholder="Search alumni, news, jobs…"
                               value="{{ request('q') }}">
                    </div>
                </form>

                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="{{ $me->avatar_url }}" class="avatar" width="24" height="24" alt="">
                            {{ $me->firstname }} <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('portal.profile.show') }}"><i class="fa fa-user"></i> My Profile</a></li>
                            <li><a href="{{ route('home') }}"><i class="fa fa-globe"></i> Public Site</a></li>
                            <li class="divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-link" style="padding:3px 20px;width:100%;text-align:left">
                                        <i class="fa fa-sign-out"></i> Sign out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul style="margin:0;padding-left:18px">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('assets/bower_components/datepicker/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        // Poll for unread counts so the navbar badges stay current.
        function refreshBadges() {
            $.get('{{ route('portal.messages.unread') }}', function (data) {
                $('#msgBadge').text(data.count).toggle(data.count > 0);
            });
            $.get('{{ route('portal.notifications.recent') }}', function (data) {
                $('#notifBadge').text(data.unread).toggle(data.unread > 0);
            });
        }

        refreshBadges();
        setInterval(refreshBadges, 30000);
    </script>
    @stack('scripts')
</body>

</html>
