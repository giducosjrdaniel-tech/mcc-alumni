@extends('layouts.portal')

@section('title', 'Notifications')

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel-card">
                <div class="head clearfix">
                    <span class="pull-left">Notifications</span>
                    <form method="POST" action="{{ route('portal.notifications.read') }}" class="pull-right">
                        @csrf
                        <button class="btn btn-link btn-xs" style="padding:0">Mark all as read</button>
                    </form>
                </div>
                <div class="body">
                    @forelse ($notifications as $notification)
                        <a href="{{ $notification->url }}"
                           style="display:block;padding:12px 0;border-bottom:1px solid #eef0f3;color:inherit;
                                  background:{{ $notification->is_read ? 'transparent' : '#f0f6fc' }}">
                            <strong>{{ $notification->title }}</strong>
                            @unless ($notification->is_read)
                                <span class="label label-info">New</span>
                            @endunless
                            <div class="text-muted">{{ $notification->message }}</div>
                            <div class="text-muted small">{{ $notification->created_at?->diffForHumans() }}</div>
                        </a>
                    @empty
                        <p class="text-muted">Nothing here yet.</p>
                    @endforelse

                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
