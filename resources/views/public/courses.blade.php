@extends('layouts.homepage')

@section('title', 'Courses')

@section('content')
    @include('partials.page-header', ['heading' => 'Courses'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">COURSES</h6>
                <h1 class="mb-5">Programs Offered</h1>
            </div>

            <div class="row g-4">
                @forelse ($courses as $course)
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <span class="badge bg-primary">{{ $course->courCode ?: 'Program' }}</span>
                                <h5 class="card-title mt-3">{{ $course->course_name }}</h5>
                                <p class="text-muted small mb-0">
                                    {{ $course->department ?: 'General' }} ·
                                    {{ number_format($course->alumni_count) }} graduate(s)
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No programs listed yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
