@extends('layouts.public')

@section('title', 'News')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container clearfix">
            <h1 class="pull-left" style="margin:0">News &amp; Announcements</h1>
            <form method="GET" class="pull-right form-inline" style="margin-top:6px">
                <input type="text" name="q" class="form-control" placeholder="Search news…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-warning">Search</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                @forelse ($news as $article)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <a href="{{ route('news.show', $article) }}"><img src="{{ $article->image_url_full }}" alt=""></a>
                            <div class="body">
                                <h4><a href="{{ route('news.show', $article) }}" style="color:#1b3a5c">{{ $article->news_title }}</a></h4>
                                <p class="text-muted small">
                                    {{ $article->news_created }}
                                    @if ($article->news_author) · by {{ $article->news_author }} @endif
                                </p>
                                <p>{{ $article->excerpt }}</p>
                                <a href="{{ route('news.show', $article) }}" class="btn btn-sm btn-default">Read more</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No articles found.</div>
                @endforelse
            </div>

            {{ $news->links() }}
        </div>
    </section>
@endsection
