@extends('layouts.homepage')

@section('title', 'Gallery')

@section('content')
    @include('partials.page-header', ['heading' => 'Gallery'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">GALLERY</h6>
                <h1 class="mb-5">Photo Gallery</h1>
            </div>

            <div class="row g-4">
                @forelse ($albums as $album)
                    <div class="col-lg-3 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm">
                            <a href="{{ route('gallery.show', $album) }}">
                                <img src="{{ $album->cover_url }}" class="card-img-top"
                                     style="height:180px;object-fit:cover" alt="{{ $album->gallery_name }}">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title mb-1">
                                    <a href="{{ route('gallery.show', $album) }}"
                                       class="text-decoration-none text-dark">{{ $album->gallery_name }}</a>
                                </h5>
                                <p class="text-muted small mb-0">{{ $album->images_count }} photo(s)</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No albums published yet.</div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $albums->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
