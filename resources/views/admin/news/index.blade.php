@extends('layouts.admin')

@section('title', 'News')
@section('heading', 'News')
@section('subheading', number_format($news->total()) . ' article(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add News</a>
            <form method="GET" class="pull-right form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search title…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr><th style="width:90px">Image</th><th>Title</th><th>Author</th><th>Published</th><th>Views</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($news as $article)
                        <tr>
                            <td><img src="{{ $article->image_url_full }}" width="70" height="46" style="object-fit:cover" alt=""></td>
                            <td>
                                <strong>{{ $article->news_title }}</strong>
                                <div class="text-muted small">{{ $article->excerpt }}</div>
                            </td>
                            <td>{{ $article->news_author ?: '—' }}</td>
                            <td>{{ $article->news_created }}</td>
                            <td>{{ number_format($article->views) }}</td>
                            <td class="text-right">
                                <a href="{{ route('news.show', $article) }}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-eye"></i></a>
                                <a href="{{ route('admin.news.edit', $article) }}" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.news.destroy', $article) }}" style="display:inline"
                                      data-confirm="Move this article to trash?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No news yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box-footer">{{ $news->links() }}</div>
    </div>
@endsection
