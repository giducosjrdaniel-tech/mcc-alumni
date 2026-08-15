@extends('layouts.portal')

@section('title', $job->job_title)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="panel-card">
                <div class="body">
                    <div style="display:flex;gap:14px;align-items:center;margin-bottom:14px">
                        <img src="{{ $job->logo_url_full }}" width="58" height="58" style="border-radius:8px;object-fit:cover" alt="">
                        <div>
                            <h2 style="margin:0;font-weight:700;font-size:24px">{{ $job->job_title }}</h2>
                            <p class="text-muted" style="margin:0">{{ $job->company_name }}</p>
                        </div>
                    </div>

                    <p>
                        @if ($job->work_time)<span class="label label-info">{{ $job->work_time }}</span>@endif
                        @if ($job->salary_range)<span class="label label-success">{{ $job->salary_range }}</span>@endif
                        @if ($job->location)<span class="label label-default">{{ $job->location }}</span>@endif
                    </p>

                    <div style="font-size:16px;line-height:1.7">{!! $job->job_description !!}</div>

                    @if ($job->about_the_role)
                        <h4>About the Role</h4>
                        <p style="white-space:pre-line">{{ $job->about_the_role }}</p>
                    @endif

                    @if ($job->expertise_specification)
                        <h4>Required Expertise</h4>
                        <p style="white-space:pre-line">{{ $job->expertise_specification }}</p>
                    @endif

                    <hr>
                    @if ($applied)
                        <button class="btn btn-success" disabled><i class="fa fa-check"></i> Application submitted</button>
                    @else
                        <form method="POST" action="{{ route('portal.jobs.apply', $job) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg">Apply for this role</button>
                            <p class="text-muted small" style="margin-top:8px">
                                Your profile details are sent with the application. Keep them current on
                                <a href="{{ route('portal.profile.show') }}">your profile</a>.
                            </p>
                        </form>
                    @endif
                </div>
            </div>

            @include('portal.partials.comments', ['type' => 'job', 'id' => $job->id, 'comments' => $job->comments])
        </div>

        <div class="col-md-4">
            <div class="panel-card">
                <div class="head">Summary</div>
                <div class="body">
                    <p><strong>Company</strong><br>{{ $job->company_name }}</p>
                    <p><strong>Location</strong><br>{{ $job->location ?: 'Flexible' }}</p>
                    <p><strong>Type</strong><br>{{ $job->work_time ?: 'Not specified' }}</p>
                    <p><strong>Salary</strong><br>{{ $job->salary_range ?: 'Negotiable' }}</p>
                    <p style="margin:0"><strong>Posted</strong><br>{{ $job->job_created }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
