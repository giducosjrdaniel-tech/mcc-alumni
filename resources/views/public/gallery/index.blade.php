@extends('layouts.public')

@section('title', 'Gallery')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container"><h1 style="margin:0">Photo Gallery</h1></div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                @forelse ($albums as $album)
                    <div class="col-md-3 col-sm-6">
                        <div class="card-tile">
                            <a href="{{ route('gallery.show', $album) }}"><img src="{{ $album->cover_url }}" alt=""></a>
                            <div class="body">
                                <h4><a href="{{ route('gallery.show', $album) }}" style="color:#1b3a5c">{{ $album->gallery_name }}</a></h4>
                                <p class="text-muted small" style="margin:0">{{ $album->images_count }} photo(s)</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No albums published yet.</div>
                @endforelse
            </div>

            {{ $albums->links() }}
        </div>
    </section>
@endsection
