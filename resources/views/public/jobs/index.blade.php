@extends('layouts.homepage')

@section('title', 'Careers')

@section('content')
    @include('partials.page-header', ['heading' => 'Job Posting', 'current' => 'Careers'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">JOBS</h6>
                <h1 class="mb-5">Career Opportunities</h1>
            </div>

            <form method="GET" class="row g-2 justify-content-center mb-5">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control border-0 bg-light px-4" style="height:55px"
                           placeholder="Role or company…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary px-4" style="height:55px">Search</button>
                </div>
            </form>

            @forelse ($jobs as $job)
                <div class="card border-0 shadow-sm mb-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-auto">
                                <img src="{{ $job->logo_url_full }}" width="60" height="60"
                                     style="border-radius:8px;object-fit:cover" alt="{{ $job->company_name }}">
                            </div>
                            <div class="col">
                                <h5 class="mb-1">
                                    <a href="{{ route('jobs.show', $job) }}"
                                       class="text-decoration-none text-dark">{{ $job->job_title }}</a>
                                </h5>
                                <p class="text-muted mb-2">
                                    {{ $job->company_name }}
                                    @if ($job->location)
                                        · <i class="fa fa-map-marker-alt me-1"></i>{{ $job->location }}
                                    @endif
                                </p>
                                <div>
                                    @if ($job->work_time)
                                        <span class="badge bg-info">{{ $job->work_time }}</span>
                                    @endif
                                    @if ($job->salary_range)
                                        <span class="badge bg-success">{{ $job->salary_range }}</span>
                                    @endif
                                    @if ($job->job_categories)
                                        <span class="badge bg-secondary">{{ $job->job_categories }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-auto text-md-end">
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary">View Role</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No open positions right now.</p>
            @endforelse

            <div class="d-flex justify-content-center mt-5">
                {{ $jobs->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
