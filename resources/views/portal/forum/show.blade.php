@extends('layouts.portal')

@section('title', $forum->forumName)

@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="panel-card">
                <div class="body">
                    <div style="display:flex;gap:12px;margin-bottom:14px">
                        <img src="{{ $forum->author?->avatar_url ?? asset('assets/img/profile.png') }}"
                             class="avatar" width="46" height="46" alt="">
                        <div>
                            <h2 style="margin:0;font-weight:700;font-size:22px">{{ $forum->forumName }}</h2>
                            <p class="text-muted" style="margin:0">
                                {{ $forum->author?->full_name ?? 'Former member' }} · {{ $forum->createdAt }}
                            </p>
                        </div>
                    </div>

                    <p style="font-size:16px;line-height:1.7;white-space:pre-line">{{ $forum->forumDescription }}</p>

                    <hr>
                    <form method="POST" action="{{ route('portal.content.react', ['forum', $forum->id]) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $liked ? 'danger' : 'default' }}">
                            <i class="fa fa-heart"></i> {{ $forum->heart_count }}
                        </button>
                    </form>

                    @if ($forum->alumniId === auth()->id())
                        <form method="POST" action="{{ route('portal.forum.destroy', $forum) }}" style="display:inline"
                              data-confirm="Delete this discussion and all its replies?">
                            @csrf @method('DELETE')
                            <button class="btn btn-link text-danger">Delete discussion</button>
                        </form>
                    @endif
                </div>
            </div>

            @include('portal.partials.comments', ['type' => 'forum', 'id' => $forum->id, 'comments' => $forum->comments])
        </div>

        <div class="col-md-3">
            <a href="{{ route('portal.forum.index') }}" class="btn btn-default btn-block">
                <i class="fa fa-arrow-left"></i> All discussions
            </a>
        </div>
    </div>
@endsection
