@extends('layouts.public')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h1>Mabini Colleges Alumni Tracker</h1>
                    <p style="font-size:18px;opacity:.92">
                        Stay connected with your batch, follow college news and events, and find career
                        opportunities shared by fellow graduates.
                    </p>
                    <p style="margin-top:22px">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-lg btn-warning">Claim Your Account</a>
                            <a href="{{ route('login') }}" class="btn btn-lg btn-default">Sign In</a>
                        @else
                            <a href="{{ route('portal.feed') }}" class="btn btn-lg btn-warning">Go to My Portal</a>
                        @endguest
                        @if ($latestBuild)
                            <a href="{{ route('app.download') }}" class="btn btn-lg btn-link" style="color:#fff">
                                <i class="fa fa-android"></i> Get the app (v{{ $latestBuild->version }})
                            </a>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="stat-strip">
        <div class="container">
            <div class="row text-center">
                @foreach ([['Alumni', $stats['alumni']], ['Events Held', $stats['events']], ['Open Positions', $stats['jobs']], ['Programs', $stats['courses']]] as [$label, $value])
                    <div class="col-sm-3 col-xs-6">
                        <div class="num">{{ number_format($value) }}</div>
                        <div class="text-muted">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-title clearfix">
                <h2 class="pull-left" style="font-size:24px">Latest News</h2>
                <a href="{{ route('news.index') }}" class="pull-right btn btn-default btn-sm" style="margin-top:6px">View all</a>
            </div>

            <div class="row">
                @forelse ($news as $article)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <a href="{{ route('news.show', $article) }}"><img src="{{ $article->image_url_full }}" alt=""></a>
                            <div class="body">
                                <h4><a href="{{ route('news.show', $article) }}" style="color:#1b3a5c">{{ $article->news_title }}</a></h4>
                                <p class="text-muted small">{{ $article->news_created }}</p>
                                <p>{{ $article->excerpt }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-muted">No news published yet.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" style="background:#f5f7fa">
        <div class="container">
            <div class="section-title clearfix">
                <h2 class="pull-left" style="font-size:24px">Upcoming Events</h2>
                <a href="{{ route('events.index') }}" class="pull-right btn btn-default btn-sm" style="margin-top:6px">View all</a>
            </div>

            <div class="row">
                @forelse ($events as $event)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <a href="{{ route('events.show', $event) }}"><img src="{{ $event->image_url_full }}" alt=""></a>
                            <div class="body">
                                <h4><a href="{{ route('events.show', $event) }}" style="color:#1b3a5c">{{ $event->event_title }}</a></h4>
                                <p class="text-muted small">
                                    <i class="fa fa-calendar"></i> {{ $event->event_date }}
                                    @if ($event->event_venue) · <i class="fa fa-map-marker"></i> {{ $event->event_venue }} @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-muted">No events scheduled.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-title clearfix">
                <h2 class="pull-left" style="font-size:24px">Career Opportunities</h2>
                <a href="{{ route('jobs.index') }}" class="pull-right btn btn-default btn-sm" style="margin-top:6px">View all</a>
            </div>

            <div class="row">
                @forelse ($jobs as $job)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <div class="body">
                                <div style="display:flex;gap:12px;align-items:center;margin-bottom:8px">
                                    <img src="{{ $job->logo_url_full }}" width="42" height="42"
                                         style="border-radius:6px;object-fit:cover" alt="">
                                    <div>
                                        <h4 style="margin:0"><a href="{{ route('jobs.show', $job) }}" style="color:#1b3a5c">{{ $job->job_title }}</a></h4>
                                        <small class="text-muted">{{ $job->company_name }}</small>
                                    </div>
                                </div>
                                <p class="text-muted small">
                                    <i class="fa fa-map-marker"></i> {{ $job->location ?: 'Location flexible' }}
                                    @if ($job->work_time) · {{ $job->work_time }} @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-muted">No open positions right now.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" style="background:#f5f7fa">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2 style="margin-top:0;font-weight:700">Get in touch</h2>
                    <p class="text-muted">
                        Questions about reunions, records or the alumni association? Send us a message and
                        the alumni office will get back to you.
                    </p>
                </div>
                <div class="col-md-6">
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6 form-group">
                                <input type="text" name="name" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="col-sm-6 form-group">
                                <input type="email" name="email" class="form-control" placeholder="Your email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="4" placeholder="Your message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
