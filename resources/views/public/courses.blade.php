@extends('layouts.public')

@section('title', 'Courses')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container"><h1 style="margin:0">Programs Offered</h1></div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                @forelse ($courses as $course)
                    <div class="col-md-4 col-sm-6">
                        <div class="card-tile">
                            <div class="body">
                                <span class="label label-primary">{{ $course->courCode ?: 'Program' }}</span>
                                <h4 style="margin-top:8px">{{ $course->course_name }}</h4>
                                <p class="text-muted small" style="margin:0">
                                    {{ $course->department ?: 'General' }} ·
                                    {{ number_format($course->alumni_count) }} graduate(s)
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No programs listed yet.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
