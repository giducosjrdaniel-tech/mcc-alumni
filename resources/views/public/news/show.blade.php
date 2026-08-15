@extends('layouts.homepage')

@section('title', $news->news_title)

@section('content')
    @include('partials.page-header', [
        'heading' => 'News',
        'parent' => ['label' => 'News', 'url' => route('news.index')],
        'current' => Str::limit($news->news_title, 40),
    ])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <h1 class="mb-3">{{ $news->news_title }}</h1>
                    <p class="text-muted">
                        <i class="fa fa-calendar me-1"></i>{{ $news->news_created }}
                        @if ($news->news_author) · by {{ $news->news_author }} @endif
                        · <i class="fa fa-eye me-1"></i>{{ number_format($news->views) }} views
                    </p>

                    <img src="{{ $news->image_url_full }}" class="img-fluid rounded my-4"
                         style="width:100%;max-height:420px;object-fit:cover" alt="{{ $news->news_title }}">

                    <div style="font-size:16px;line-height:1.7">
                        {!! $news->news_description !!}
                    </div>

                    @guest
                        <div class="alert alert-info mt-4">
                            <a href="{{ route('login') }}">Sign in</a> to like this post and join the discussion.
                        </div>
                    @else
                        <a href="{{ route('portal.news.show', $news) }}" class="btn btn-primary mt-4">
                            <i class="fa fa-comments me-2"></i>Discuss in the portal
                        </a>
                    @endguest
                </div>

                <div class="col-lg-4">
                    <h4 class="mb-3">More News</h4>
                    @foreach ($related as $item)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body py-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('news.show', $item) }}"
                                       class="text-decoration-none text-dark">{{ $item->news_title }}</a>
                                </h6>
                                <p class="text-muted small mb-0">{{ $item->news_created }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
