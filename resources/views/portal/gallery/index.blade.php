@extends('layouts.portal')

@section('title', 'Gallery')

@section('content')
    <div class="panel-card">
        <div class="head">Photo Albums</div>
        <div class="body">
            <div class="row">
                @forelse ($albums as $album)
                    <div class="col-md-3 col-sm-6" style="margin-bottom:18px">
                        <a href="{{ route('portal.gallery.show', $album) }}" style="color:inherit">
                            <img src="{{ $album->cover_url }}" style="width:100%;height:150px;object-fit:cover;border-radius:6px" alt="">
                            <div style="margin-top:8px;font-weight:600">{{ $album->gallery_name }}</div>
                            <div class="text-muted small">{{ $album->images_count }} photo(s)</div>
                        </a>
                    </div>
                @empty
                    <div class="col-xs-12 text-muted text-center">No albums yet.</div>
                @endforelse
            </div>

            {{ $albums->links() }}
        </div>
    </div>
@endsection
