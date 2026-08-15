@extends('layouts.portal')

@section('title', $news->news_title)

@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="panel-card">
                @if ($news->image_url)
                    <img src="{{ $news->image_url_full }}" class="post-img" alt="">
                @endif
                <div class="body">
                    <h2 style="margin-top:0;font-weight:700">{{ $news->news_title }}</h2>
                    <p class="text-muted">
                        {{ $news->news_created }}
                        @if ($news->news_author) · by {{ $news->news_author }} @endif
                        · <i class="fa fa-eye"></i> {{ number_format($news->views) }}
                    </p>

                    <div style="font-size:16px;line-height:1.7">{!! $news->news_description !!}</div>

                    <hr>
                    <form method="POST" action="{{ route('portal.content.react', ['news', $news->id]) }}">
                        @csrf
                        <button type="submit" class="btn btn-{{ $liked ? 'danger' : 'default' }}">
                            <i class="fa fa-heart"></i> {{ $liked ? 'Liked' : 'Like' }} ({{ $news->heart_count }})
                        </button>
                    </form>
                </div>
            </div>

            @include('portal.partials.comments', ['type' => 'news', 'id' => $news->id, 'comments' => $news->comments])
        </div>

        <div class="col-md-3">
            <a href="{{ route('portal.feed') }}" class="btn btn-default btn-block">
                <i class="fa fa-arrow-left"></i> Back to feed
            </a>
        </div>
    </div>
@endsection
