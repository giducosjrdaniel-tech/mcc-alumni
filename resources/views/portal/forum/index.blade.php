@extends('layouts.portal')

@section('title', 'Forum')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel-card">
                <div class="head">Discussions</div>
                <div class="body">
                    <form method="GET" class="form-inline" style="margin-bottom:16px">
                        <input type="text" name="q" class="form-control" placeholder="Search discussions…"
                               value="{{ $filters['q'] ?? '' }}">
                        <button class="btn btn-default">Search</button>
                    </form>

                    @forelse ($forums as $forum)
                        <div style="border-bottom:1px solid #eef0f3;padding:12px 0">
                            <div style="display:flex;gap:12px">
                                <img src="{{ $forum->author?->avatar_url ?? asset('assets/img/profile.png') }}"
                                     class="avatar" width="40" height="40" alt="">
                                <div style="flex:1">
                                    <h4 style="margin:0 0 4px;font-size:16px">
                                        <a href="{{ route('portal.forum.show', $forum) }}" style="color:#1b3a5c">{{ $forum->forumName }}</a>
                                    </h4>
                                    <p class="text-muted small" style="margin:0 0 6px">
                                        {{ $forum->author?->full_name ?? 'Former member' }} · {{ $forum->createdAt }}
                                    </p>
                                    <p style="margin:0">{{ Str::limit($forum->forumDescription, 160) }}</p>
                                    <p class="text-muted small" style="margin:6px 0 0">
                                        <i class="fa fa-comment"></i> {{ $forum->comments_count }}
                                        · <i class="fa fa-heart"></i> {{ $forum->heart_count }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No discussions yet. Start one on the right.</p>
                    @endforelse

                    {{ $forums->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <form method="POST" action="{{ route('portal.forum.store') }}" class="panel-card">
                @csrf
                <div class="head">Start a Discussion</div>
                <div class="body">
                    <div class="form-group">
                        <label>Topic</label>
                        <input type="text" name="forumName" class="form-control" required value="{{ old('forumName') }}">
                    </div>
                    <div class="form-group">
                        <label>What's on your mind?</label>
                        <textarea name="forumDescription" class="form-control" rows="5" required>{{ old('forumDescription') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Post Discussion</button>
                </div>
            </form>
        </div>
    </div>
@endsection
