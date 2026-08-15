@extends('layouts.public')

@section('title', 'Alumni Directory')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container"><h1 style="margin:0">Alumni Directory</h1></div>
    </section>

    <section class="section">
        <div class="container">
            <form method="GET" class="row" style="margin-bottom:24px">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Search by name or company…"
                           value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="course" class="form-control">
                        <option value="">All courses</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(($filters['course'] ?? '') == $course->id)>
                                {{ $course->label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="batch" class="form-control">
                        <option value="">All batch years</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(($filters['batch'] ?? '') == $batch->id)>
                                {{ $batch->batch_yrs }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary btn-block">Search</button>
                </div>
            </form>

            <div class="row">
                @forelse ($alumni as $person)
                    <div class="col-md-3 col-sm-6">
                        <div class="card-tile text-center">
                            <div class="body">
                                <img src="{{ $person->avatar_url }}" width="80" height="80"
                                     style="border-radius:50%;object-fit:cover;margin-bottom:10px" alt="">
                                <h4 style="margin:0 0 4px">
                                    <a href="{{ route('directory.show', $person) }}" style="color:#1b3a5c">{{ $person->full_name }}</a>
                                </h4>
                                <p class="text-muted small" style="margin:0">
                                    {{ $person->position ?: 'Alumni' }}
                                    @if ($person->company) <br>{{ $person->company }} @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">No alumni match that search.</div>
                @endforelse
            </div>

            {{ $alumni->links() }}
        </div>
    </section>
@endsection
