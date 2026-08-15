@extends('layouts.public')

@section('title', $event->event_title)

@section('content')
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('events.index') }}">Events</a></li>
                        <li class="active">{{ Str::limit($event->event_title, 40) }}</li>
                    </ol>

                    <h1 style="margin-top:0;font-weight:700">{{ $event->event_title }}</h1>

                    <img src="{{ $event->image_url_full }}" class="img-responsive"
                         style="border-radius:6px;margin:18px 0;width:100%;max-height:420px;object-fit:cover" alt="">

                    <div style="font-size:16px;line-height:1.7">{!! $event->event_description !!}</div>

                    @auth
                        <p style="margin-top:26px">
                            <a href="{{ route('portal.events.show', $event) }}" class="btn btn-primary">
                                <i class="fa fa-check"></i> RSVP in the portal
                            </a>
                        </p>
                    @else
                        <div class="alert alert-info" style="margin-top:26px">
                            <a href="{{ route('login') }}">Sign in</a> to let the organisers know you are attending.
                        </div>
                    @endauth
                </div>

                <div class="col-md-4">
                    <div class="card-tile">
                        <div class="body">
                            <h4 style="margin-top:0">Event Details</h4>
                            <p><i class="fa fa-calendar"></i> <strong>Date</strong><br>{{ $event->event_date }}</p>
                            <p><i class="fa fa-map-marker"></i> <strong>Venue</strong><br>{{ $event->event_venue ?: 'To be announced' }}</p>
                            <p><i class="fa fa-user"></i> <strong>Organizer</strong><br>{{ $event->event_author ?: 'Alumni Office' }}</p>
                            <p class="text-muted small" style="margin:0">
                                <i class="fa fa-eye"></i> {{ number_format($event->views) }} views
                            </p>
                        </div>
                    </div>

                    <h4>Other Events</h4>
                    @foreach ($related as $item)
                        <div class="card-tile">
                            <div class="body">
                                <h4 style="font-size:15px">
                                    <a href="{{ route('events.show', $item) }}" style="color:#1b3a5c">{{ $item->event_title }}</a>
                                </h4>
                                <p class="text-muted small" style="margin:0">{{ $item->event_date }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
