@extends('layouts.homepage')

@section('title', $job->job_title)

@section('content')
    @include('partials.page-header', [
        'heading' => 'Job Posting',
        'parent' => ['label' => 'Careers', 'url' => route('jobs.index')],
        'current' => Str::limit($job->job_title, 40),
    ])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="{{ $job->logo_url_full }}" width="64" height="64"
                             style="border-radius:8px;object-fit:cover" alt="{{ $job->company_name }}">
                        <div>
                            <h1 class="mb-0" style="font-size:28px">{{ $job->job_title }}</h1>
                            <p class="text-muted mb-0">{{ $job->company_name }}</p>
                        </div>
                    </div>

                    <div style="font-size:16px;line-height:1.7">{!! $job->job_description !!}</div>

                    @if ($job->about_the_role)
                        <h3 class="mt-4">About the Role</h3>
                        <p style="white-space:pre-line">{{ $job->about_the_role }}</p>
                    @endif

                    @if ($job->expertise_specification)
                        <h3 class="mt-4">Required Expertise</h3>
                        <p style="white-space:pre-line">{{ $job->expertise_specification }}</p>
                    @endif

                    @auth
                        <a href="{{ route('portal.jobs.show', $job) }}" class="btn btn-primary btn-lg mt-4">
                            Apply through the portal
                        </a>
                    @else
                        <div class="alert alert-info mt-4">
                            <a href="{{ route('login') }}">Sign in</a> to apply for this role.
                        </div>
                    @endauth
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Summary</h5>
                            <p class="mb-2"><strong>Location</strong><br>{{ $job->location ?: 'Flexible' }}</p>
                            <p class="mb-2"><strong>Type</strong><br>{{ $job->work_time ?: 'Not specified' }}</p>
                            <p class="mb-2"><strong>Salary</strong><br>{{ $job->salary_range ?: 'Negotiable' }}</p>
                            <p class="mb-2"><strong>Category</strong><br>{{ $job->job_categories ?: 'General' }}</p>
                            <p class="mb-0"><strong>Posted</strong><br>{{ $job->job_created }}</p>
                        </div>
                    </div>

                    <h4 class="mb-3">Similar Roles</h4>
                    @foreach ($related as $item)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body py-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('jobs.show', $item) }}"
                                       class="text-decoration-none text-dark">{{ $item->job_title }}</a>
                                </h6>
                                <p class="text-muted small mb-0">{{ $item->company_name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
