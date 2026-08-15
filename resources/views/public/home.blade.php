@extends('layouts.homepage')

@section('title', 'Home')

@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('assets/homepage/img/carousel-1.png') }}" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Welcome Back</h5>
                                <h1 class="display-3 text-white animated slideInDown">Reconnect. Rediscover.</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Welcome to the MCC Alumni Network! We are thrilled
                                    to have you back and eager to help you reconnect with old friends, reimagine your
                                    future, and rediscover the spirit of our beloved institution.</p>
                                @guest
                                    <a href="{{ route('login') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Signin</a>
                                @else
                                    <a href="{{ route('portal.feed') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Go to My Portal</a>
                                @endguest
                                @if ($latestBuild)
                                    <a href="{{ route('app.download') }}"
                                       class="btn btn-outline-light py-md-3 px-md-5 animated slideInLeft">
                                        <i class="fa fa-android me-2"></i>Get the app (v{{ $latestBuild->version }})
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('assets/homepage/img/graduation_carousel_1.png') }}" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h1 class="display-3 text-white animated slideInDown">Exclusive Events &amp; Career
                                    Opportunities</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Gain access to alumni-only events. Explore
                                    exclusive job listings, mentorship programs, and career development resources
                                    tailored just for you. Whether it's professional networking or social gatherings,
                                    there's always something exciting happening. Your success is our pride.</p>
                                @guest
                                    <a href="{{ route('login') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Signin</a>
                                @else
                                    <a href="{{ route('jobs.index') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Browse Jobs</a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('assets/homepage/img/graduation_carousel.png') }}" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                     style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h1 class="display-3 text-white animated slideInDown">Give Back &amp; Stay Informed</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Share your experience, volunteer, or contribute to
                                    our various programs. Receive updates on the latest news, research breakthroughs,
                                    and achievements from our community. Celebrate the milestones that keep our legacy
                                    alive. Your involvement can inspire current students and shape the future of our
                                    institution.</p>
                                @guest
                                    <a href="{{ route('login') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Signin</a>
                                @else
                                    <a href="{{ route('news.index') }}"
                                       class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read the News</a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ([
                    ['fa-newspaper', 'News', 'Explore our comprehensive news section to stay informed about the latest events, and updates', 'news.index', '0.1s'],
                    ['fa-calendar', 'Event', "Stay engaged with Madridejos Community College's vibrant alumni network.", 'events.index', '0.3s'],
                    ['fa-briefcase', 'Job Opportunities', 'Find the latest job openings tailored for our alumni.', 'jobs.index', '0.5s'],
                    ['fa-book-open', 'Gallery Library', 'Discover photos, videos, and more from our alumni events and achievements.', 'gallery.index', '0.7s'],
                ] as [$icon, $label, $blurb, $routeName, $delay])
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="{{ $delay }}">
                        <div class="service-item text-center pt-3">
                            <div class="p-2" style="height: 250px;">
                                <i class="fa fa-3x {{ $icon }} text-primary mb-4"></i>
                                <h5 class="mb-3">{{ $label }}</h5>
                                <p>{{ $blurb }}</p>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route($routeName) }}">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100"
                             src="{{ asset('assets/homepage/img/Community-College-Madridejos-ee8b60f4.jpeg') }}" alt=""
                             style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to MCC ALUMNI</h1>
                    <p class="mb-4">Welcome to the Madridejos Community College (MCC) Alumni Network! Our community is
                        built on the shared experiences and achievements of our graduates, fostering lifelong
                        connections and supporting each other's professional and personal growth.</p>
                    <div class="row gy-2 gx-4 mb-4">
                        @foreach ([
                            'Celebrating Achievements', 'Lifelong Learning', 'Community Engagement',
                            'Connecting Graduates', 'Networking Opportunities', 'Career Development',
                        ] as $point)
                            <div class="col-sm-6">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>{{ $point }}</p>
                            </div>
                        @endforeach
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="{{ route('about') }}">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Department Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">DEPARTMENT</h6>
                <h1 class="mb-5">DEPARTMENT</h1>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        @foreach ([
                            ['bsit.png', 'IT Department', '0.1s'],
                            ['education.png', 'Education Department', '0.3s'],
                            ['bshm.png', 'HM Department', '0.3s'],
                            ['bsba.png', 'BSBA Department', '0.5s'],
                        ] as [$img, $deptName, $delay])
                            <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="{{ $delay }}">
                                <a class="position-relative d-block overflow-hidden" href="{{ route('courses') }}">
                                    <img class="img-fluid" src="{{ asset('assets/homepage/img/'.$img) }}"
                                         alt="{{ $deptName }}">
                                    <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3"
                                         style="margin: 1px;">
                                        <h5 class="m-0">{{ $deptName }}</h5>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="{{ route('courses') }}">
                        <img class="img-fluid position-absolute w-100 h-100"
                             src="{{ asset('assets/homepage/img/sir-manuel-p4eU0iHsBoU-unsplash.jpg') }}" alt=""
                             style="object-fit: cover;">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Department End -->

    <!-- News Start -->
    @if ($news->isNotEmpty())
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.2s">
                    <h6 class="section-title bg-white text-center px-3">News</h6>
                    <h1 class="mb-5">News</h1>
                </div>
                <div class="owl-carousel testimonial-carousel position-relative">
                    @foreach ($news as $article)
                        <div class="testimonial-item">
                            <div class="item">
                                <a class="probootstrap-featured-news-box" href="{{ route('news.show', $article) }}">
                                    <figure class="probootstrap-media">
                                        <img src="{{ $article->image_url_full }}" alt="{{ $article->news_title }}"
                                             class="img-responsive fixed-dimension-img">
                                    </figure>
                                    <div class="probootstrap-text">
                                        <h3 class="news-title">{{ $article->news_title }}</h3>
                                        <p class="news-description">{{ $article->excerpt }}</p>
                                        <span class="probootstrap-date">
                                            <i class="fa fa-calendar me-1"></i>{{ $article->news_created }}
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-primary mt-4" style="float:right">View All</a>
            </div>
        </div>
    @endif
    <!-- News End -->

    <!-- Event Start -->
    @if ($events->isNotEmpty())
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="section-title bg-white text-center px-3">EVENT</h6>
                    <h1 class="mb-5">EVENT</h1>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach ($events as $event)
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="item">
                                <a class="probootstrap-featured-news-box" href="{{ route('events.show', $event) }}">
                                    <figure class="probootstrap-media">
                                        <img src="{{ $event->image_url_full }}" alt="{{ $event->event_title }}"
                                             class="img-responsive fixed-dimension-img">
                                    </figure>
                                    <div class="probootstrap-text"
                                         style="border-top:1px solid silver;border-left:1px solid silver;border-right:1px solid silver;box-shadow:0 4px 8px 0 rgba(0,0,0,.2);">
                                        <h3 class="event-title">{{ $event->event_title }}</h3>
                                        <span class="probootstrap-date" style="font-size:14px">
                                            <i class="fa fa-calendar me-1"></i><b>Date of Event:</b>
                                            {{ $event->event_date }}
                                            @if ($event->event_venue)
                                                | <b>Venue:</b> {{ $event->event_venue }}
                                            @endif
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('events.index') }}" class="btn btn-primary mt-4" style="float:right">View All</a>
            </div>
        </div>
    @endif
    <!-- Event End -->

    <!-- Jobs Start -->
    @if ($jobs->isNotEmpty())
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="section-title bg-white text-center px-3">JOBS</h6>
                    <h1 class="mb-5">Available Job Listings</h1>
                </div>
                <div class="row g-4 justify-content-center">
                    @foreach ($jobs as $job)
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="item">
                                <a class="probootstrap-featured-news-box" href="{{ route('jobs.show', $job) }}">
                                    <figure class="probootstrap-media">
                                        <img src="{{ $job->logo_url_full }}" alt="{{ $job->job_title }}"
                                             class="img-responsive fixed-dimension-img">
                                    </figure>
                                    <div class="probootstrap-text"
                                         style="border-top:1px solid silver;border-left:1px solid silver;border-right:1px solid silver;box-shadow:0 4px 8px 0 rgba(0,0,0,.2);">
                                        <h3 class="job-title">{{ $job->job_title }}</h3>
                                        <span class="probootstrap-date" style="font-size:14px">
                                            <b>Company:</b> {{ $job->company_name }}
                                            @if ($job->work_time) | <b>Work Time:</b> {{ $job->work_time }} @endif
                                            @if ($job->location) | <b>Location:</b> {{ $job->location }} @endif
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-4" style="float:right">View All</a>
            </div>
        </div>
    @endif
    <!-- Jobs End -->

    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">CONTACT</h6>
                <h1 class="mb-5">Get in touch</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control border-0 bg-light px-4"
                                       style="height:55px" placeholder="Your name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control border-0 bg-light px-4"
                                       style="height:55px" placeholder="Your email" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="text" name="subject" class="form-control border-0 bg-light px-4"
                                       style="height:55px" placeholder="Subject" value="{{ old('subject') }}" required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" rows="5" class="form-control border-0 bg-light px-4 py-3"
                                          placeholder="Your message" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection
