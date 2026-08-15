@extends('layouts.portal')

@section('title', $alumni->full_name)

@section('content')
    <div class="panel-card">
        <div style="height:170px;background:url('{{ $alumni->cover_url }}') center/cover;border-radius:6px 6px 0 0"></div>
        <div class="body" style="position:relative">
            <img src="{{ $alumni->avatar_url }}" class="avatar" width="104" height="104"
                 style="border:4px solid #fff;background:#fff;position:absolute;top:-52px;left:22px" alt="">

            <div style="margin-left:150px;min-height:60px" class="clearfix">
                <div class="pull-left">
                    <h2 style="margin:0 0 4px">{{ $alumni->full_name }}</h2>
                    <p class="text-muted" style="margin:0">
                        {{ $alumni->position ?: 'Alumni' }}
                        @if ($alumni->company) at {{ $alumni->company }} @endif
                    </p>
                </div>
                <a href="{{ route('portal.messages.thread', $alumni) }}" class="btn btn-primary pull-right">
                    <i class="fa fa-envelope"></i> Message
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="panel-card">
                <div class="head">About</div>
                <div class="body">
                    <p>{{ $alumni->bio ?: 'This alumni has not written a bio yet.' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="panel-card">
                <div class="head">Details</div>
                <div class="body">
                    <dl class="dl-horizontal">
                        <dt>Course</dt><dd>{{ $alumni->courseRef?->course_name ?? '—' }}</dd>
                        <dt>Batch Year</dt><dd>{{ $alumni->batchRef?->batch_yrs ?? '—' }}</dd>
                        <dt>Employment</dt><dd>{{ $alumni->work_status ?: '—' }}</dd>
                        <dt>Field of Work</dt><dd>{{ $alumni->field_of_work ?: '—' }}</dd>
                        <dt>Company</dt><dd>{{ $alumni->company ?: '—' }}</dd>
                        <dt>Location</dt>
                        <dd>{{ collect([$alumni->city, $alumni->state])->filter()->join(', ') ?: '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
