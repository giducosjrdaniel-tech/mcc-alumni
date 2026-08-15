@extends('layouts.admin')

@section('title', 'Alumni Profile')
@section('heading', $alumni->full_name)
@section('subheading', $alumni->email)

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="box box-primary">
                <div class="box-body box-profile">
                    <img class="profile-user-img img-responsive img-circle" src="{{ $alumni->avatar_url }}" alt="Profile photo">
                    <h3 class="profile-username text-center">{{ $alumni->full_name }}</h3>
                    <p class="text-muted text-center">{{ $alumni->position ?: 'No position on record' }}</p>

                    <ul class="list-group list-group-unbordered">
                        <li class="list-group-item"><b>Student ID</b> <span class="pull-right">{{ $alumni->studentid ?: '—' }}</span></li>
                        <li class="list-group-item"><b>Course</b> <span class="pull-right">{{ $alumni->courseRef?->course_name ?? '—' }}</span></li>
                        <li class="list-group-item"><b>Batch</b> <span class="pull-right">{{ $alumni->batchRef?->batch_yrs ?? '—' }}</span></li>
                        <li class="list-group-item"><b>Account</b>
                            <span class="pull-right">
                                <span class="label label-{{ $alumni->verified ? 'success' : 'warning' }}">
                                    {{ $alumni->verified ? 'Claimed' : 'Unclaimed' }}
                                </span>
                            </span>
                        </li>
                    </ul>

                    <a href="{{ route('admin.alumni.edit', $alumni) }}" class="btn btn-primary btn-block">
                        <i class="fa fa-pencil"></i> Edit
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box box-info">
                <div class="box-header with-border"><h3 class="box-title">Details</h3></div>
                <div class="box-body">
                    <dl class="dl-horizontal">
                        <dt>Gender</dt><dd>{{ $alumni->gender ?: '—' }}</dd>
                        <dt>Birthdate</dt><dd>{{ $alumni->birthdate?->format('F j, Y') ?? '—' }}</dd>
                        <dt>Civil Status</dt><dd>{{ $alumni->civilstatus ?: '—' }}</dd>
                        <dt>Contact</dt><dd>{{ $alumni->contactnumber ?: '—' }}</dd>
                        <dt>Address</dt>
                        <dd>{{ collect([$alumni->addressline1, $alumni->city, $alumni->state, $alumni->zipcode])->filter()->join(', ') ?: '—' }}</dd>
                        <dt>Work Status</dt><dd>{{ $alumni->work_status ?: '—' }}</dd>
                        <dt>Classification</dt><dd>{{ $alumni->work_classification ?: '—' }}</dd>
                        <dt>Field of Work</dt><dd>{{ $alumni->field_of_work ?: '—' }}</dd>
                        <dt>Company</dt><dd>{{ $alumni->company ?: '—' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="box box-success">
                <div class="box-header with-border"><h3 class="box-title">Event Participation</h3></div>
                <div class="box-body no-padding">
                    <table class="table table-striped">
                        <tbody>
                            @forelse ($alumni->participations as $participation)
                                <tr>
                                    <td>{{ $participation->event?->event_title ?? 'Deleted event' }}</td>
                                    <td class="text-right">{{ $participation->event?->event_date }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted">No events attended.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="box box-warning">
                <div class="box-header with-border"><h3 class="box-title">Surveys Completed</h3></div>
                <div class="box-body no-padding">
                    <table class="table table-striped">
                        <tbody>
                            @forelse ($alumni->surveyLogs as $log)
                                <tr>
                                    <td>{{ $log->survey?->survey_title ?? 'Deleted survey' }}</td>
                                    <td class="text-right">{{ $log->completion_date }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted">No surveys completed.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
