@extends('layouts.admin')

@section('title', 'Gallery')
@section('heading', 'Gallery')
@section('subheading', number_format($albums->total()) . ' album(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> New Album</a>
            <form method="GET" class="pull-right form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search albums…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body">
            <div class="row">
                @forelse ($albums as $album)
                    <div class="col-md-3 col-sm-6">
                        <div class="thumbnail">
                            <img src="{{ $album->cover_url }}" style="height:160px;width:100%;object-fit:cover" alt="">
                            <div class="caption">
                                <h4 style="margin-top:0">{{ $album->gallery_name }}</h4>
                                <p class="text-muted small">{{ $album->images_count }} photo(s) · {{ $album->created_on }}</p>
                                <a href="{{ route('admin.gallery.images', $album) }}" class="btn btn-xs btn-primary">
                                    <i class="fa fa-picture-o"></i> Photos
                                </a>
                                <a href="{{ route('admin.gallery.edit', $album) }}" class="btn btn-xs btn-default">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.gallery.destroy', $album) }}" style="display:inline"
                                      data-confirm="Move this album to trash?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No albums yet.</div>
                @endforelse
            </div>

            {{ $albums->links() }}
        </div>
    </div>
@endsection
