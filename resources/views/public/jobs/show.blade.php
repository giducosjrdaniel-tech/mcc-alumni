@extends('layouts.public')

@section('title', $job->job_title)

@section('content')
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('jobs.index') }}">Careers</a></li>
                        <li class="active">{{ Str::limit($job->job_title, 40) }}</li>
                    </ol>

                    <div style="display:flex;gap:16px;align-items:center;margin-bottom:18px">
                        <img src="{{ $job->logo_url_full }}" width="64" height="64" style="border-radius:8px;object-fit:cover" alt="">
                        <div>
                            <h1 style="margin:0;font-weight:700;font-size:28px">{{ $job->job_title }}</h1>
                            <p class="text-muted" style="margin:0">{{ $job->company_name }}</p>
                        </div>
                    </div>

                    <div style="font-size:16px;line-height:1.7">{!! $job->job_description !!}</div>

                    @if ($job->about_the_role)
                        <h3>About the Role</h3>
                        <p style="white-space:pre-line">{{ $job->about_the_role }}</p>
                    @endif

                    @if ($job->expertise_specification)
                        <h3>Required Expertise</h3>
                        <p style="white-space:pre-line">{{ $job->expertise_specification }}</p>
                    @endif

                    @auth
                        <p style="margin-top:26px">
                            <a href="{{ route('portal.jobs.show', $job) }}" class="btn btn-primary btn-lg">Apply through the portal</a>
                        </p>
                    @else
                        <div class="alert alert-info" style="margin-top:26px">
                            <a href="{{ route('login') }}">Sign in</a> to apply for this role.
                        </div>
                    @endauth
                </div>

                <div class="col-md-4">
                    <div class="card-tile">
                        <div class="body">
                            <h4 style="margin-top:0">Summary</h4>
                            <p><strong>Location</strong><br>{{ $job->location ?: 'Flexible' }}</p>
                            <p><strong>Type</strong><br>{{ $job->work_time ?: 'Not specified' }}</p>
                            <p><strong>Salary</strong><br>{{ $job->salary_range ?: 'Negotiable' }}</p>
                            <p><strong>Category</strong><br>{{ $job->job_categories ?: 'General' }}</p>
                            <p><strong>Posted</strong><br>{{ $job->job_created }}</p>
                        </div>
                    </div>

                    <h4>Similar Roles</h4>
                    @foreach ($related as $item)
                        <div class="card-tile">
                            <div class="body">
                                <h4 style="font-size:15px">
                                    <a href="{{ route('jobs.show', $item) }}" style="color:#1b3a5c">{{ $item->job_title }}</a>
                                </h4>
                                <p class="text-muted small" style="margin:0">{{ $item->company_name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
