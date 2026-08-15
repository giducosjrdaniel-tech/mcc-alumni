@extends('layouts.portal')

@section('title', 'My Profile')

@section('content')
    <div class="panel-card">
        <div style="height:190px;background:url('{{ $alumni->cover_url }}') center/cover;position:relative;border-radius:6px 6px 0 0">
            <form method="POST" action="{{ route('portal.profile.cover') }}" enctype="multipart/form-data"
                  style="position:absolute;right:12px;bottom:12px">
                @csrf
                <label class="btn btn-default btn-sm" style="margin:0">
                    <i class="fa fa-camera"></i> Change cover
                    <input type="file" name="cover" accept="image/*" style="display:none" onchange="this.form.submit()">
                </label>
            </form>
        </div>

        <div class="body" style="position:relative">
            <form method="POST" action="{{ route('portal.profile.avatar') }}" enctype="multipart/form-data"
                  style="position:absolute;top:-52px;left:22px">
                @csrf
                <img src="{{ $alumni->avatar_url }}" class="avatar" width="104" height="104"
                     style="border:4px solid #fff;background:#fff" alt="">
                <label class="btn btn-default btn-xs" style="display:block;margin-top:6px">
                    <i class="fa fa-camera"></i> Change
                    <input type="file" name="avatar" accept="image/*" style="display:none" onchange="this.form.submit()">
                </label>
            </form>

            <div style="margin-left:150px;min-height:64px">
                <h2 style="margin:0 0 4px">{{ $alumni->full_name }}</h2>
                <p class="text-muted" style="margin:0">
                    {{ $alumni->position ?: 'Alumni' }}
                    @if ($alumni->company) at {{ $alumni->company }} @endif
                    · {{ $alumni->courseRef?->course_name ?? 'Course not set' }}
                    · Batch {{ $alumni->batchRef?->batch_yrs ?? '—' }}
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <form method="POST" action="{{ route('portal.profile.bio') }}" class="panel-card">
                @csrf @method('PUT')
                <div class="head">About Me</div>
                <div class="body">
                    <textarea name="bio" class="form-control" rows="5"
                              placeholder="Tell fellow alumni about yourself…">{{ $alumni->bio }}</textarea>
                    <button class="btn btn-primary btn-sm btn-block" style="margin-top:10px">Save Bio</button>
                </div>
            </form>

            <form method="POST" action="{{ route('portal.profile.password') }}" class="panel-card">
                @csrf @method('PUT')
                <div class="head">Change Password</div>
                <div class="body">
                    <div class="form-group">
                        <input type="password" name="current_password" class="form-control" placeholder="Current password" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="New password" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password" required>
                    </div>
                    <button class="btn btn-warning btn-sm btn-block">Update Password</button>
                </div>
            </form>

            <div class="panel-card">
                <div class="head">Events Attended</div>
                <div class="body">
                    @forelse ($participations as $participation)
                        <div style="margin-bottom:8px">
                            <a href="{{ route('portal.events.show', $participation->event_id) }}">
                                {{ $participation->event?->event_title ?? 'Deleted event' }}
                            </a>
                            <div class="text-muted small">{{ $participation->event?->event_date }}</div>
                        </div>
                    @empty
                        <p class="text-muted">No events yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <form method="POST" action="{{ route('portal.profile.update') }}" class="panel-card">
                @csrf @method('PUT')
                <div class="head">My Details</div>
                <div class="body">
                    @include('portal.profile._fields')
                </div>
                <div class="body" style="border-top:1px solid #eef0f3;text-align:right">
                    <button type="submit" class="btn btn-primary">Save Profile</button>
                </div>
            </form>
        </div>
    </div>
@endsection
