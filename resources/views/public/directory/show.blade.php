@extends('layouts.homepage')

@section('title', $alumni->full_name)

@section('content')
    @include('partials.page-header', [
        'heading' => 'Alumni',
        'parent' => ['label' => 'Directory', 'url' => route('directory.index')],
        'current' => $alumni->full_name,
    ])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <img src="{{ $alumni->avatar_url }}" width="130" height="130"
                                 style="border-radius:50%;object-fit:cover" class="mb-3" alt="">
                            <h3 class="mb-1">{{ $alumni->full_name }}</h3>
                            <p class="text-muted mb-2">{{ $alumni->position ?: 'Alumni' }}</p>
                            @if ($alumni->company)
                                <p class="mb-0"><i class="fa fa-building me-2"></i>{{ $alumni->company }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Profile</h5>

                            @if ($alumni->bio)
                                <p>{{ $alumni->bio }}</p>
                                <hr>
                            @endif

                            <dl class="row mb-0">
                                <dt class="col-sm-4">Course</dt>
                                <dd class="col-sm-8">{{ $alumni->courseRef?->course_name ?? '—' }}</dd>

                                <dt class="col-sm-4">Batch Year</dt>
                                <dd class="col-sm-8">{{ $alumni->batchRef?->batch_yrs ?? '—' }}</dd>

                                <dt class="col-sm-4">Employment</dt>
                                <dd class="col-sm-8">{{ $alumni->work_status ?: '—' }}</dd>

                                <dt class="col-sm-4">Field of Work</dt>
                                <dd class="col-sm-8">{{ $alumni->field_of_work ?: '—' }}</dd>

                                <dt class="col-sm-4">Location</dt>
                                <dd class="col-sm-8">
                                    {{ collect([$alumni->city, $alumni->state])->filter()->join(', ') ?: '—' }}
                                </dd>
                            </dl>

                            @auth
                                <a href="{{ route('portal.messages.thread', $alumni) }}" class="btn btn-primary mt-4">
                                    <i class="fa fa-envelope me-2"></i>Send a message
                                </a>
                            @else
                                <p class="text-muted mt-4 mb-0">
                                    <a href="{{ route('login') }}">Sign in</a> to message this alumni.
                                </p>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
