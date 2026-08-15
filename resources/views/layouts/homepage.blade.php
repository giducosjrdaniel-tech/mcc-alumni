<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') — MCC Alumni Tracker</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/logo/alumni_logo.png') }}">

    {{-- The landing page keeps the original template's typography. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap">

    <link rel="stylesheet" href="{{ asset('assets/bower_components/fontawesome-pro-5.15.3-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/homepage/lib/animate/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/homepage/lib/owlcarousel/assets/owl.carousel.min.css') }}">

    {{--
        Bootstrap 5, bundled with the landing-page template under
        public/assets/homepage/ -- which is what this layout is named after.
        It is the layout for the whole public site, not just the landing page;
        the Bootstrap 3 layouts/public.blade.php it replaced is gone.
    --}}
    <link rel="stylesheet" href="{{ asset('assets/homepage/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/homepage/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/homepage/css/styles-merged.css') }}">

    @stack('styles')
</head>

<body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-graduation-cap me-3"></i>MCC ALUMNI</h2>
        </a>

        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                @auth
                    <a href="{{ route('portal.feed') }}" class="nav-item nav-link">MY PORTAL</a>
                    <a href="#" class="nav-item nav-link"
                       onclick="event.preventDefault();document.getElementById('nav-logout').submit()">LOGOUT</a>
                    <form id="nav-logout" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                @else
                    <a href="{{ route('home') }}"
                       class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}"
                       class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('courses') }}"
                       class="nav-item nav-link {{ request()->routeIs('courses') ? 'active' : '' }}">Courses</a>
                    <a href="{{ route('news.index') }}"
                       class="nav-item nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}">News</a>
                    <a href="{{ route('events.index') }}"
                       class="nav-item nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">Event</a>
                    <a href="{{ route('jobs.index') }}"
                       class="nav-item nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}">Job Posting</a>
                    <a href="{{ route('gallery.index') }}"
                       class="nav-item nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">Gallery</a>
                @endauth
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    @if (session('success'))
        <div class="container-xxl pt-4">
            <div class="container">
                <div class="alert alert-success mb-0">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container-xxl pt-4">
            <div class="container">
                <div class="alert alert-danger mb-0">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @yield('content')

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="{{ route('about') }}">About Us</a>
                    <a class="btn btn-link" href="{{ route('directory.index') }}">Alumni Directory</a>
                    <a class="btn btn-link" href="{{ route('courses') }}">Courses</a>
                    <a class="btn btn-link" href="{{ route('gallery.index') }}">Gallery</a>
                    <a class="btn btn-link" href="{{ route('admin.login') }}">Administrator</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Madridejos, Cebu, Philippines</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>alumni@mcc.edu.ph</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        @forelse ($footerGalleries ?? [] as $album)
                            <div class="col-4">
                                <a href="{{ route('gallery.show', $album) }}">
                                    <img class="img-fluid bg-light p-1" src="{{ $album->cover_url }}"
                                         alt="{{ $album->gallery_name }}">
                                </a>
                            </div>
                        @empty
                            <div class="col-12"><p class="mb-0">No albums published yet.</p></div>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Logo</h4>
                    <div class="row g-2 pt-2">
                        <img src="{{ asset('assets/images/logo/alumni_logo.png') }}" alt="MCC Alumni"
                             style="border-radius:50%;width:100px;height:auto">
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="{{ route('home') }}">MCC Alumni Tracker</a>,
                        All Right Reserved.<br><br>
                        Madridejos Community College
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="{{ route('home') }}">Home</a>
                            <a href="{{ route('news.index') }}">News</a>
                            <a href="{{ route('events.index') }}">Event</a>
                            <a href="{{ route('jobs.index') }}">Jobs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>

    <script src="{{ asset('assets/bower_components/datepicker/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/homepage/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/homepage/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/homepage/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/homepage/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/homepage/js/main.js') }}"></script>

    <script>
        // The template ships Bootstrap 5 CSS but no JS bundle, and the collapse
        // toggle is the only behaviour this page needs from it.
        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = document.querySelector(button.getAttribute('data-bs-target'));
                if (target) {
                    target.classList.toggle('show');
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
