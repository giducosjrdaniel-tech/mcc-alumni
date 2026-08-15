@extends('layouts.public')

@section('title', $album->gallery_name)

@section('content')
    <section class="section">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                <li class="active">{{ $album->gallery_name }}</li>
            </ol>

            <h1 style="margin-top:0;font-weight:700">{{ $album->gallery_name }}</h1>
            <p class="text-muted">{{ $album->images->count() }} photo(s) · {{ $album->created_on }}</p>

            <div class="row">
                @forelse ($album->images as $image)
                    <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:20px">
                        <a href="{{ $image->url }}" target="_blank">
                            <img src="{{ $image->url }}" class="img-responsive"
                                 style="border-radius:6px;height:180px;width:100%;object-fit:cover" alt="">
                        </a>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">This album has no photos yet.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
