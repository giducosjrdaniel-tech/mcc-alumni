@extends('layouts.homepage')

@section('title', 'Events')

@section('content')
    @include('partials.page-header', ['heading' => 'Event'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">EVENT</h6>
                <h1 class="mb-5">Alumni Events</h1>
            </div>

            <form method="GET" class="row g-2 justify-content-center mb-5">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control border-0 bg-light px-4" style="height:55px"
                           placeholder="Search events…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary px-4" style="height:55px">Search</button>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($events as $event)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm">
                            <a href="{{ route('events.show', $event) }}">
                                <img src="{{ $event->image_url_full }}" class="card-img-top"
                                     style="height:200px;object-fit:cover" alt="{{ $event->event_title }}">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('events.show', $event) }}"
                                       class="text-decoration-none text-dark">{{ $event->event_title }}</a>
                                </h5>
                                <p class="text-muted small mb-3">
                                    <i class="fa fa-calendar me-1"></i>{{ $event->event_date }}
                                    @if ($event->event_venue)
                                        <br><i class="fa fa-map-marker-alt me-1"></i>{{ $event->event_venue }}
                                    @endif
                                </p>
                                <a href="{{ route('events.show', $event) }}"
                                   class="btn btn-sm btn-outline-primary">Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No events found.</div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
