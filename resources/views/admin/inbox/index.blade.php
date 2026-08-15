@extends('layouts.admin')

@section('title', 'Inbox')
@section('heading', 'Inbox')
@section('subheading', $unread . ' unread message(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <form method="GET" class="form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search name, email, subject…"
                       value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body">
            @forelse ($queries as $query)
                <div class="panel {{ $query->is_read ? 'panel-default' : 'panel-info' }}">
                    <div class="panel-heading clearfix">
                        <strong>{{ $query->subject ?: '(No subject)' }}</strong>
                        @unless ($query->is_read)
                            <span class="label label-info">New</span>
                        @endunless
                        <span class="pull-right text-muted">{{ $query->date ?: $query->created_at?->format('M j, Y') }}</span>
                    </div>
                    <div class="panel-body">
                        <p class="text-muted" style="margin-bottom:8px">
                            From <strong>{{ $query->name }}</strong>
                            &lt;<a href="mailto:{{ $query->email }}">{{ $query->email }}</a>&gt;
                        </p>
                        <p style="white-space:pre-line">{{ $query->message }}</p>

                        <div class="text-right">
                            @unless ($query->is_read)
                                <form method="POST" action="{{ route('admin.inbox.read', $query) }}" style="display:inline">
                                    @csrf
                                    <button class="btn btn-xs btn-primary"><i class="fa fa-check"></i> Mark read</button>
                                </form>
                            @endunless
                            <a href="mailto:{{ $query->email }}?subject=Re: {{ urlencode($query->subject ?? '') }}"
                               class="btn btn-xs btn-success"><i class="fa fa-reply"></i> Reply</a>
                            <form method="POST" action="{{ route('admin.inbox.destroy', $query) }}" style="display:inline"
                                  data-confirm="Delete this message?">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center">The inbox is empty.</p>
            @endforelse

            {{ $queries->links() }}
        </div>
    </div>
@endsection
