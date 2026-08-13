@extends('layouts.app')

@section('title', 'Welcome to MCCAlumni')

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-body p-5 text-center">
                    <h1 class="display-4 mb-3">
                        <i class="fas fa-graduation-cap" style="color: #667eea;"></i>
                    </h1>
                    <h2 class="mb-3">Welcome to MCCAlumni</h2>
                    <p class="lead text-muted mb-4">
                        A comprehensive alumni management system built with Laravel 11 and MySQL
                    </p>

                    <div class="row mt-5">
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 h-100" style="background: #f8f9ff;">
                                <div class="card-body">
                                    <i class="fas fa-users fa-2x mb-3" style="color: #667eea;"></i>
                                    <h5 class="card-title">Alumni Directory</h5>
                                    <p class="card-text text-muted small">Manage and search alumni profiles</p>
                                    <a href="{{ route('alumni.index') }}" class="btn btn-primary btn-sm">View Alumni</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 h-100" style="background: #f8f9ff;">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt fa-2x mb-3" style="color: #667eea;"></i>
                                    <h5 class="card-title">Events</h5>
                                    <p class="card-text text-muted small">Upcoming alumni events and reunions</p>
                                    <a href="{{ route('events.index') }}" class="btn btn-primary btn-sm">View Events</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 h-100" style="background: #f8f9ff;">
                                <div class="card-body">
                                    <i class="fas fa-newspaper fa-2x mb-3" style="color: #667eea;"></i>
                                    <h5 class="card-title">News</h5>
                                    <p class="card-text text-muted small">Latest news and articles</p>
                                    <a href="{{ route('news.index') }}" class="btn btn-primary btn-sm">View News</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 h-100" style="background: #f8f9ff;">
                                <div class="card-body">
                                    <i class="fas fa-briefcase fa-2x mb-3" style="color: #667eea;"></i>
                                    <h5 class="card-title">Job Postings</h5>
                                    <p class="card-text text-muted small">Career opportunities</p>
                                    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">View Jobs</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="alert alert-info">
                        <h5 class="alert-heading"><i class="fas fa-info-circle"></i> Getting Started</h5>
                        <p class="mb-0">
                            This Laravel application is ready to manage your alumni community. 
                            Start by exploring the different sections or <a href="{{ route('alumni.create') }}" class="alert-link">adding new alumni</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
