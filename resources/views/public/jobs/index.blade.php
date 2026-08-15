@extends('layouts.public')

@section('title', 'Careers')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container clearfix">
            <h1 class="pull-left" style="margin:0">Career Opportunities</h1>
            <form method="GET" class="pull-right form-inline" style="margin-top:6px">
                <input type="text" name="q" class="form-control" placeholder="Role or company…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-warning">Search</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @forelse ($jobs as $job)
                <div class="card-tile">
                    <div class="body">
                        <div class="row">
                            <div class="col-sm-1 col-xs-2">
                                <img src="{{ $job->logo_url_full }}" width="52" height="52"
                                     style="border-radius:6px;object-fit:cover" alt="">
                            </div>
                            <div class="col-sm-8 col-xs-10">
                                <h4 style="margin:0 0 4px">
                                    <a href="{{ route('jobs.show', $job) }}" style="color:#1b3a5c">{{ $job->job_title }}</a>
                                </h4>
                                <p class="text-muted" style="margin:0">
                                    {{ $job->company_name }}
                                    @if ($job->location) · <i class="fa fa-map-marker"></i> {{ $job->location }} @endif
                                </p>
                                <p style="margin:6px 0 0">
                                    @if ($job->work_time)<span class="label label-info">{{ $job->work_time }}</span>@endif
                                    @if ($job->salary_range)<span class="label label-success">{{ $job->salary_range }}</span>@endif
                                    @if ($job->job_categories)<span class="label label-default">{{ $job->job_categories }}</span>@endif
                                </p>
                            </div>
                            <div class="col-sm-3 text-right">
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary">View Role</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No open positions right now.</p>
            @endforelse

            {{ $jobs->links() }}
        </div>
    </section>
@endsection
