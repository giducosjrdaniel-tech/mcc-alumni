@extends('layouts.public')

@section('title', $alumni->full_name)

@section('content')
    <section class="section">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('directory.index') }}">Alumni</a></li>
                <li class="active">{{ $alumni->full_name }}</li>
            </ol>

            <div class="row">
                <div class="col-md-4">
                    <div class="card-tile text-center">
                        <div class="body">
                            <img src="{{ $alumni->avatar_url }}" width="130" height="130"
                                 style="border-radius:50%;object-fit:cover;margin-bottom:12px" alt="">
                            <h3 style="margin:0 0 4px">{{ $alumni->full_name }}</h3>
                            <p class="text-muted">{{ $alumni->position ?: 'Alumni' }}</p>
                            @if ($alumni->company)
                                <p><i class="fa fa-building"></i> {{ $alumni->company }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card-tile">
                        <div class="body">
                            <h4 style="margin-top:0">Profile</h4>
                            @if ($alumni->bio)
                                <p>{{ $alumni->bio }}</p>
                                <hr>
                            @endif

                            <dl class="dl-horizontal">
                                <dt>Course</dt><dd>{{ $alumni->courseRef?->course_name ?? '—' }}</dd>
                                <dt>Batch Year</dt><dd>{{ $alumni->batchRef?->batch_yrs ?? '—' }}</dd>
                                <dt>Employment</dt><dd>{{ $alumni->work_status ?: '—' }}</dd>
                                <dt>Field of Work</dt><dd>{{ $alumni->field_of_work ?: '—' }}</dd>
                                <dt>Location</dt>
                                <dd>{{ collect([$alumni->city, $alumni->state])->filter()->join(', ') ?: '—' }}</dd>
                            </dl>

                            @auth
                                <a href="{{ route('portal.messages.thread', $alumni) }}" class="btn btn-primary">
                                    <i class="fa fa-envelope"></i> Send a message
                                </a>
                            @else
                                <p class="text-muted">
                                    <a href="{{ route('login') }}">Sign in</a> to message this alumni.
                                </p>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
