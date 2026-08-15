@php $admin = auth('admin')->user(); @endphp

<header class="main-header">
    <a href="{{ route('admin.dashboard') }}" class="logo">
        <span class="logo-mini"><b>MCC</b></span>
        <span class="logo-lg"><b>MCC</b> Alumni</span>
    </a>

    <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li>
                    <a href="{{ route('home') }}" target="_blank" title="View public site">
                        <i class="fa fa-external-link"></i>
                    </a>
                </li>

                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="{{ $admin->avatar_url }}" class="user-image" alt="Profile photo">
                        <span class="hidden-xs">{{ $admin->full_name }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <img src="{{ $admin->avatar_url }}" class="img-circle" alt="Profile photo">
                            <p>
                                {{ $admin->full_name }}
                                <small>Signed in since {{ $admin->created_on?->format('M Y') ?? '—' }}</small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                            </div>
                            <div class="pull-right">
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </li>

                <li>
                    <form method="POST" action="{{ route('admin.lock.engage') }}">
                        @csrf
                        <button type="submit" class="btn btn-link navbar-btn" title="Lock screen"
                                style="color:#fff;text-decoration:none">
                            <i class="fa fa-lock"></i>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</header>
