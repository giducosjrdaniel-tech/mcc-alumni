@extends('layouts.homepage')

@section('title', $album->gallery_name)

@section('content')
    @include('partials.page-header', [
        'heading' => 'Gallery',
        'parent' => ['label' => 'Gallery', 'url' => route('gallery.index')],
        'current' => $album->gallery_name,
    ])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">ALBUM</h6>
                <h1 class="mb-2">{{ $album->gallery_name }}</h1>
                <p class="text-muted mb-5">
                    {{ $album->images->count() }} photo(s) · {{ $album->created_on }}
                </p>
            </div>

            <div class="row g-3">
                @forelse ($album->images as $image)
                    <div class="col-lg-3 col-md-4 col-6 wow zoomIn" data-wow-delay="0.1s">
                        <a href="{{ $image->url }}" target="_blank" rel="noopener">
                            <img src="{{ $image->url }}" class="img-fluid rounded"
                                 style="height:180px;width:100%;object-fit:cover" alt="{{ $album->gallery_name }}">
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">This album has no photos yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
