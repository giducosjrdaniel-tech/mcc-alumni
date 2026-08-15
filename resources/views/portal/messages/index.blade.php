@extends('layouts.portal')

@section('title', 'Messages')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel-card">
                <div class="head">Conversations</div>
                <div class="body">
                    @forelse ($conversations as $conversation)
                        <a href="{{ route('portal.messages.thread', $conversation['alumni']) }}"
                           style="display:flex;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid #eef0f3;color:inherit">
                            <img src="{{ $conversation['alumni']->avatar_url }}" class="avatar" width="42" height="42" alt="">
                            <div style="flex:1;min-width:0">
                                <div style="font-weight:600">{{ $conversation['alumni']->full_name }}</div>
                                <div class="text-muted small" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                    {{ Str::limit($conversation['latest']?->content, 40) }}
                                </div>
                            </div>
                            @if ($conversation['unread'])
                                <span class="badge" style="background:#e0245e">{{ $conversation['unread'] }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-muted">No conversations yet. Start one from the list on the right.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="panel-card">
                <div class="head">Start a new conversation</div>
                <div class="body">
                    <div class="row">
                        @foreach ($contacts as $contact)
                            <div class="col-sm-6">
                                <a href="{{ route('portal.messages.thread', $contact) }}"
                                   style="display:flex;gap:10px;align-items:center;padding:8px 0;color:inherit">
                                    <img src="{{ $contact->avatar_url }}" class="avatar" width="34" height="34" alt="">
                                    <span>{{ $contact->full_name }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
