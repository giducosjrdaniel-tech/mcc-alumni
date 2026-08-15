@extends('layouts.public')

@section('title', $news->news_title)

@section('content')
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('news.index') }}">News</a></li>
                        <li class="active">{{ Str::limit($news->news_title, 40) }}</li>
                    </ol>

                    <h1 style="margin-top:0;font-weight:700">{{ $news->news_title }}</h1>
                    <p class="text-muted">
                        {{ $news->news_created }}
                        @if ($news->news_author) · by {{ $news->news_author }} @endif
                        · <i class="fa fa-eye"></i> {{ number_format($news->views) }} views
                    </p>

                    <img src="{{ $news->image_url_full }}" class="img-responsive"
                         style="border-radius:6px;margin:18px 0;width:100%;max-height:420px;object-fit:cover" alt="">

                    <div style="font-size:16px;line-height:1.7">
                        {!! $news->news_description !!}
                    </div>

                    @guest
                        <div class="alert alert-info" style="margin-top:26px">
                            <a href="{{ route('login') }}">Sign in</a> to like this post and join the discussion.
                        </div>
                    @else
                        <p style="margin-top:26px">
                            <a href="{{ route('portal.news.show', $news) }}" class="btn btn-primary">
                                <i class="fa fa-comments"></i> Discuss in the portal
                            </a>
                        </p>
                    @endguest
                </div>

                <div class="col-md-4">
                    <h4>More News</h4>
                    @foreach ($related as $item)
                        <div class="card-tile">
                            <div class="body">
                                <h4 style="font-size:15px">
                                    <a href="{{ route('news.show', $item) }}" style="color:#1b3a5c">{{ $item->news_title }}</a>
                                </h4>
                                <p class="text-muted small" style="margin:0">{{ $item->news_created }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
