@extends('layouts.public')

@section('title', 'Events')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container clearfix">
            <h1 class="pull-left" style="margin:0">Alumni Events</h1>
            <form method="GET" class="pull-right form-inline" style="margin-top:6px">
                <input type="text" name="q" class="form-control" placeholder="Search events…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-warning">Search</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                @forelse ($events as $event)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <a href="{{ route('events.show', $event) }}"><img src="{{ $event->image_url_full }}" alt=""></a>
                            <div class="body">
                                <h4><a href="{{ route('events.show', $event) }}" style="color:#1b3a5c">{{ $event->event_title }}</a></h4>
                                <p class="text-muted small">
                                    <i class="fa fa-calendar"></i> {{ $event->event_date }}<br>
                                    @if ($event->event_venue)<i class="fa fa-map-marker"></i> {{ $event->event_venue }}@endif
                                </p>
                                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-default">Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No events found.</div>
                @endforelse
            </div>

            {{ $events->links() }}
        </div>
    </section>
@endsection
