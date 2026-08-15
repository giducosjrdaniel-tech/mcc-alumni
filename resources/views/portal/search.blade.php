@extends('layouts.portal')

@section('title', 'Search')

@section('content')
    <div class="panel-card">
        <div class="head">Results for "{{ $term }}"</div>
        <div class="body">
            @if (! $term)
                <p class="text-muted">Type something into the search box above.</p>
            @else
                <h4>Alumni</h4>
                @forelse ($alumni as $person)
                    <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid #eef0f3">
                        <img src="{{ $person->avatar_url }}" class="avatar" width="34" height="34" alt="">
                        <div style="flex:1">
                            <a href="{{ route('portal.profile.other', $person) }}" style="font-weight:600">{{ $person->full_name }}</a>
                            <div class="text-muted small">{{ $person->position ?: 'Alumni' }} {{ $person->company ? '· '.$person->company : '' }}</div>
                        </div>
                        <a href="{{ route('portal.messages.thread', $person) }}" class="btn btn-xs btn-default">Message</a>
                    </div>
                @empty
                    <p class="text-muted">No alumni matched.</p>
                @endforelse

                <h4 style="margin-top:24px">News</h4>
                @forelse ($news as $article)
                    <div style="padding:6px 0">
                        <a href="{{ route('portal.news.show', $article) }}">{{ $article->news_title }}</a>
                        <span class="text-muted small"> — {{ $article->news_created }}</span>
                    </div>
                @empty
                    <p class="text-muted">No news matched.</p>
                @endforelse

                <h4 style="margin-top:24px">Events</h4>
                @forelse ($events as $event)
                    <div style="padding:6px 0">
                        <a href="{{ route('portal.events.show', $event) }}">{{ $event->event_title }}</a>
                        <span class="text-muted small"> — {{ $event->event_date }}</span>
                    </div>
                @empty
                    <p class="text-muted">No events matched.</p>
                @endforelse

                <h4 style="margin-top:24px">Jobs</h4>
                @forelse ($jobs as $job)
                    <div style="padding:6px 0">
                        <a href="{{ route('portal.jobs.show', $job) }}">{{ $job->job_title }}</a>
                        <span class="text-muted small"> — {{ $job->company_name }}</span>
                    </div>
                @empty
                    <p class="text-muted">No jobs matched.</p>
                @endforelse
            @endif
        </div>
    </div>
@endsection
