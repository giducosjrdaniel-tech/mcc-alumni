@extends('layouts.homepage')

@section('title', 'About')

@section('content')
    @include('partials.page-header', ['heading' => 'About Us', 'current' => 'About'])

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <h6 class="section-title bg-white text-start pe-3">About Us</h6>
                    <h1 class="mb-4">Keeping graduates connected</h1>
                    <p class="mb-4">
                        The Madridejos Community College Alumni Tracker is the college's official system for maintaining
                        contact with its graduates. It holds the alumni register, publishes news and events,
                        shares career opportunities, and gathers the tracer-study data the college uses to
                        evaluate its programs.
                    </p>

                    <h3 class="mb-3">What you can do here</h3>
                    <div class="row gy-2 gx-4 mb-4">
                        @foreach ([
                            'Claim your account using the last name and student ID on file with the alumni office.',
                            'Keep your record current — contact details, employment and the field you work in.',
                            'Follow news and events, and let organisers know you are attending.',
                            'Browse career postings shared by the college and by fellow alumni.',
                            'Answer tracer surveys that help the college improve its programs.',
                            'Reconnect through the alumni directory, discussion forum and direct messages.',
                        ] as $point)
                            <div class="col-12">
                                <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>{{ $point }}</p>
                            </div>
                        @endforeach
                    </div>

                    <h3 class="mb-3">Your information</h3>
                    <p class="mb-0">
                        Only verified alumni can browse the directory, and only the details you choose to fill
                        in are shown there. Survey responses are used in aggregate for institutional reporting.
                    </p>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Need help?</h5>
                            <p class="text-muted">
                                If your record cannot be found, or your details are wrong, contact the alumni
                                office and they will correct the register.
                            </p>
                            <a href="{{ route('home') }}#contact" class="btn btn-primary w-100">Send a message</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
