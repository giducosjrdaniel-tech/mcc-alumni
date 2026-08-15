@extends('layouts.homepage')

@section('title', 'Alumni Directory')

@section('content')
    @include('partials.page-header', ['heading' => 'Alumni', 'current' => 'Directory'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center px-3">ALUMNI</h6>
                <h1 class="mb-5">Alumni Directory</h1>
            </div>

            <form method="GET" class="row g-2 mb-5">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control border-0 bg-light px-4" style="height:55px"
                           placeholder="Search by name or company…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="course" class="form-select border-0 bg-light px-4" style="height:55px">
                        <option value="">All courses</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(($filters['course'] ?? '') == $course->id)>
                                {{ $course->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="batch" class="form-select border-0 bg-light px-4" style="height:55px">
                        <option value="">All batch years</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(($filters['batch'] ?? '') == $batch->id)>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" style="height:55px">Search</button>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($alumni as $person)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card h-100 border-0 shadow-sm text-center">
                            <div class="card-body">
                                <img src="{{ $person->avatar_url }}" width="80" height="80"
                                     style="border-radius:50%;object-fit:cover" class="mb-3" alt="">
                                <h5 class="card-title mb-1">
                                    <a href="{{ route('directory.show', $person) }}"
                                       class="text-decoration-none text-dark">{{ $person->full_name }}</a>
                                </h5>
                                <p class="text-muted small mb-0">
                                    {{ $person->position ?: 'Alumni' }}
                                    @if ($person->company) <br>{{ $person->company }} @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No alumni match that search.</div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $alumni->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
