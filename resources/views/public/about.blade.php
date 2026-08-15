@extends('layouts.public')

@section('title', 'About')

@section('content')
    <section class="hero" style="padding:48px 0">
        <div class="container">
            <h1 style="margin:0">About the Alumni Tracker</h1>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h3 style="margin-top:0">Keeping graduates connected</h3>
                    <p>
                        The Madridejos Community College Alumni Tracker is the college's official system for maintaining
                        contact with its graduates. It holds the alumni register, publishes news and events,
                        shares career opportunities, and gathers the tracer-study data the college uses to
                        evaluate its programs.
                    </p>

                    <h3>What you can do here</h3>
                    <ul>
                        <li><strong>Claim your account</strong> using the last name and student ID on file with the alumni office.</li>
                        <li><strong>Keep your record current</strong> — contact details, employment and the field you work in.</li>
                        <li><strong>Follow news and events</strong>, and let organisers know you are attending.</li>
                        <li><strong>Browse career postings</strong> shared by the college and by fellow alumni.</li>
                        <li><strong>Answer tracer surveys</strong> that help the college improve its programs.</li>
                        <li><strong>Reconnect</strong> through the alumni directory, discussion forum and direct messages.</li>
                    </ul>

                    <h3>Your information</h3>
                    <p>
                        Only verified alumni can browse the directory, and only the details you choose to fill
                        in are shown there. Survey responses are used in aggregate for institutional reporting.
                    </p>
                </div>

                <div class="col-md-4">
                    <div class="card-tile">
                        <div class="body">
                            <h4>Need help?</h4>
                            <p class="text-muted">
                                If your record cannot be found, or your details are wrong, contact the alumni
                                office and they will correct the register.
                            </p>
                            <a href="{{ route('home') }}#contact" class="btn btn-primary btn-block">Send a message</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
