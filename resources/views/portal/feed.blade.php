@extends('layouts.portal')

@section('title', 'Feed')

@section('content')
    <div class="row">
        <div class="col-md-8">
            @if ($pendingSurveys->isNotEmpty())
                <div class="alert alert-warning">
                    <h4 style="margin-top:0"><i class="fa fa-clipboard"></i> Surveys waiting for you</h4>
                    <ul style="margin-bottom:8px">
                        @foreach ($pendingSurveys as $survey)
                            <li><a href="{{ route('portal.surveys.show', $survey) }}">{{ $survey->survey_title }}</a></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('portal.surveys.index') }}" class="btn btn-warning btn-sm">Answer now</a>
                </div>
            @endif

            @foreach ($news as $article)
                <div class="panel-card">
                    <div class="head">
                        <i class="fa fa-newspaper-o text-primary"></i> News
                        <span class="text-muted pull-right" style="font-weight:400;font-size:12px">{{ $article->news_created }}</span>
                    </div>
                    @if ($article->image_url)
                        <a href="{{ route('portal.news.show', $article) }}">
                            <img src="{{ $article->image_url_full }}" class="post-img" alt="">
                        </a>
                    @endif
                    <div class="body">
                        <h4 style="margin-top:0">
                            <a href="{{ route('portal.news.show', $article) }}" style="color:#1b3a5c">{{ $article->news_title }}</a>
                        </h4>
                        <p>{{ $article->excerpt }}</p>
                        <a href="{{ route('portal.news.show', $article) }}" class="btn btn-default btn-sm">
                            <i class="fa fa-comments"></i> Read &amp; discuss
                        </a>
                        <span class="text-muted" style="margin-left:8px">
                            <i class="fa fa-heart"></i> {{ $article->heart_count }}
                        </span>
                    </div>
                </div>
            @endforeach

            @foreach ($events as $event)
                <div class="panel-card">
                    <div class="head">
                        <i class="fa fa-calendar text-warning"></i> Event
                        <span class="text-muted pull-right" style="font-weight:400;font-size:12px">{{ $event->event_date }}</span>
                    </div>
                    @if ($event->image_url)
                        <a href="{{ route('portal.events.show', $event) }}">
                            <img src="{{ $event->image_url_full }}" class="post-img" alt="">
                        </a>
                    @endif
                    <div class="body">
                        <h4 style="margin-top:0">
                            <a href="{{ route('portal.events.show', $event) }}" style="color:#1b3a5c">{{ $event->event_title }}</a>
                        </h4>
                        <p class="text-muted">
                            <i class="fa fa-map-marker"></i> {{ $event->event_venue ?: 'Venue to be announced' }}
                        </p>
                        <a href="{{ route('portal.events.show', $event) }}" class="btn btn-default btn-sm">Details &amp; RSVP</a>
                    </div>
                </div>
            @endforeach

            @if ($news->isEmpty() && $events->isEmpty())
                <div class="panel-card"><div class="body text-center text-muted">
                    Nothing has been posted yet. Check back soon.
                </div></div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="panel-card">
                <div class="head"><i class="fa fa-briefcase"></i> Latest Jobs</div>
                <div class="body">
                    @forelse ($jobs->take(5) as $job)
                        <div style="display:flex;gap:10px;margin-bottom:12px">
                            <img src="{{ $job->logo_url_full }}" width="38" height="38" style="border-radius:6px;object-fit:cover" alt="">
                            <div>
                                <a href="{{ route('portal.jobs.show', $job) }}" style="font-weight:600;color:#1b3a5c">{{ $job->job_title }}</a>
                                <div class="text-muted small">{{ $job->company_name }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No openings right now.</p>
                    @endforelse
                </div>
            </div>

            <div class="panel-card">
                <div class="head"><i class="fa fa-comments"></i> Active Discussions</div>
                <div class="body">
                    @forelse ($forums as $forum)
                        <div style="margin-bottom:12px">
                            <a href="{{ route('portal.forum.show', $forum) }}" style="font-weight:600;color:#1b3a5c">{{ $forum->forumName }}</a>
                            <div class="text-muted small">
                                {{ $forum->author?->full_name }} · {{ $forum->comments_count }} repl(ies)
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No discussions yet.</p>
                    @endforelse
                    <a href="{{ route('portal.forum.index') }}" class="btn btn-default btn-sm btn-block">Open the forum</a>
                </div>
            </div>

            @if ($suggestedAlumni->isNotEmpty())
                <div class="panel-card">
                    <div class="head"><i class="fa fa-users"></i> From Your Batch</div>
                    <div class="body">
                        @foreach ($suggestedAlumni as $person)
                            <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
                                <img src="{{ $person->avatar_url }}" class="avatar" width="34" height="34" alt="">
                                <div style="flex:1">
                                    <a href="{{ route('portal.profile.other', $person) }}" style="font-weight:600;color:#1b3a5c">
                                        {{ $person->full_name }}
                                    </a>
                                </div>
                                <a href="{{ route('portal.messages.thread', $person) }}" class="btn btn-xs btn-default">
                                    <i class="fa fa-envelope"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
