@extends('layouts.homepage')

@section('title', 'News')

@section('content')
    @include('partials.page-header', ['heading' => 'News'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">News</h6>
                <h1 class="mb-5">News &amp; Announcements</h1>
            </div>

            <form method="GET" class="row g-2 justify-content-center mb-5">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control border-0 bg-light px-4" style="height:55px"
                           placeholder="Search news…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary px-4" style="height:55px">Search</button>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($news as $article)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm">
                            <a href="{{ route('news.show', $article) }}">
                                <img src="{{ $article->image_url_full }}" class="card-img-top"
                                     style="height:200px;object-fit:cover" alt="{{ $article->news_title }}">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('news.show', $article) }}"
                                       class="text-decoration-none text-dark">{{ $article->news_title }}</a>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <i class="fa fa-calendar me-1"></i>{{ $article->news_created }}
                                    @if ($article->news_author) · by {{ $article->news_author }} @endif
                                </p>
                                <p class="mb-3">{{ $article->excerpt }}</p>
                                <a href="{{ route('news.show', $article) }}"
                                   class="btn btn-sm btn-outline-primary">Read more</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No articles found.</div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $news->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
