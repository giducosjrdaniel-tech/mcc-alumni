@extends('layouts.homepage')

@section('title', $event->event_title)

@section('content')
    @include('partials.page-header', [
        'heading' => 'Event',
        'parent' => ['label' => 'Event', 'url' => route('events.index')],
        'current' => Str::limit($event->event_title, 40),
    ])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <h1 class="mb-3">{{ $event->event_title }}</h1>

                    <img src="{{ $event->image_url_full }}" class="img-fluid rounded my-4"
                         style="width:100%;max-height:420px;object-fit:cover" alt="{{ $event->event_title }}">

                    <div style="font-size:16px;line-height:1.7">{!! $event->event_description !!}</div>

                    @auth
                        <a href="{{ route('portal.events.show', $event) }}" class="btn btn-primary mt-4">
                            <i class="fa fa-check me-2"></i>RSVP in the portal
                        </a>
                    @else
                        <div class="alert alert-info mt-4">
                            <a href="{{ route('login') }}">Sign in</a> to let the organisers know you are attending.
                        </div>
                    @endauth
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Event Details</h5>
                            <p class="mb-2">
                                <i class="fa fa-calendar me-2"></i><strong>Date</strong><br>{{ $event->event_date }}
                            </p>
                            <p class="mb-2">
                                <i class="fa fa-map-marker-alt me-2"></i><strong>Venue</strong><br>
                                {{ $event->event_venue ?: 'To be announced' }}
                            </p>
                            <p class="mb-2">
                                <i class="fa fa-user me-2"></i><strong>Organizer</strong><br>
                                {{ $event->event_author ?: 'Alumni Office' }}
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fa fa-eye me-1"></i>{{ number_format($event->views) }} views
                            </p>
                        </div>
                    </div>

                    <h4 class="mb-3">Other Events</h4>
                    @foreach ($related as $item)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body py-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('events.show', $item) }}"
                                       class="text-decoration-none text-dark">{{ $item->event_title }}</a>
                                </h6>
                                <p class="text-muted small mb-0">{{ $item->event_date }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
