@extends('layouts.portal')

@section('title', $event->event_title)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel-card">
                @if ($event->image_url)
                    <img src="{{ $event->image_url_full }}" class="post-img" alt="">
                @endif
                <div class="body">
                    <h2 style="margin-top:0;font-weight:700">{{ $event->event_title }}</h2>
                    <p class="text-muted">
                        <i class="fa fa-calendar"></i> {{ $event->event_date }}
                        @if ($event->event_venue) · <i class="fa fa-map-marker"></i> {{ $event->event_venue }} @endif
                    </p>

                    <div style="font-size:16px;line-height:1.7">{!! $event->event_description !!}</div>

                    <hr>
                    <form method="POST" action="{{ route('portal.events.participate', $event) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $attending ? 'success' : 'primary' }}">
                            <i class="fa fa-{{ $attending ? 'check-circle' : 'plus-circle' }}"></i>
                            {{ $attending ? "You're going" : 'Count me in' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('portal.content.react', ['event', $event->id]) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $liked ? 'danger' : 'default' }}">
                            <i class="fa fa-heart"></i> {{ $event->heart_count }}
                        </button>
                    </form>
                </div>
            </div>

            @include('portal.partials.comments', ['type' => 'event', 'id' => $event->id, 'comments' => $event->comments])
        </div>

        <div class="col-md-4">
            <div class="panel-card">
                <div class="head">Attending ({{ $participants->count() }})</div>
                <div class="body">
                    @forelse ($participants as $participation)
                        <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
                            <img src="{{ $participation->alumni?->avatar_url ?? asset('assets/img/profile.png') }}"
                                 class="avatar" width="32" height="32" alt="">
                            <span>{{ $participation->alumni?->full_name ?? 'Former member' }}</span>
                        </div>
                    @empty
                        <p class="text-muted">Nobody has RSVP'd yet. Be the first.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
