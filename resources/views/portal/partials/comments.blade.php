{{--
    Comment thread shared by news, events, jobs and forum posts.

    Expects: $type (news|event|job|forum), $id (content id), $comments (top-level collection)
--}}
@php $me = auth()->user(); @endphp

<div class="panel-card">
    <div class="head">{{ $comments->count() }} comment(s)</div>
    <div class="body">
        <form method="POST" action="{{ route('portal.comments.store', [$type, $id]) }}" style="margin-bottom:20px">
            @csrf
            <div style="display:flex;gap:10px">
                <img src="{{ $me->avatar_url }}" class="avatar" width="36" height="36" alt="">
                <div style="flex:1">
                    <textarea name="comment" class="form-control" rows="2" required
                              placeholder="Write a comment…"></textarea>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top:8px">Post Comment</button>
                </div>
            </div>
        </form>

        @forelse ($comments as $comment)
            <div class="comment">
                <img src="{{ $comment->alumni?->avatar_url ?? asset('assets/img/profile.png') }}"
                     class="avatar" width="36" height="36" alt="">
                <div style="flex:1">
                    <div class="bubble">
                        <div class="who">{{ $comment->alumni?->full_name ?? 'Former member' }}</div>
                        <div>{{ $comment->comment }}</div>
                    </div>

                    <div style="font-size:12px;color:#65676b;padding:4px 12px">
                        <span>{{ $comment->date_commented }}</span>

                        <form method="POST" action="{{ route('portal.comments.react', [$type, $comment->id]) }}"
                              style="display:inline;margin-left:10px">
                            @csrf
                            <button type="submit" class="btn btn-link btn-xs" style="padding:0;color:{{ $comment->isLikedBy($me->id) ? '#e0245e' : '#65676b' }}">
                                <i class="fa fa-heart"></i> {{ $comment->heart_count }}
                            </button>
                        </form>

                        <a href="#" class="reply-toggle" data-target="reply-{{ $type }}-{{ $comment->id }}"
                           style="margin-left:10px;color:#65676b">Reply</a>

                        @if ($comment->alumni_id === $me->id)
                            <form method="POST" action="{{ route('portal.comments.destroy', [$type, $comment->id]) }}"
                                  style="display:inline;margin-left:10px" data-confirm="Delete this comment?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-link btn-xs" style="padding:0;color:#65676b">Delete</button>
                            </form>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('portal.comments.reply', [$type, $comment->id]) }}"
                          id="reply-{{ $type }}-{{ $comment->id }}" style="display:none;margin:6px 0 0 12px">
                        @csrf
                        <div style="display:flex;gap:8px">
                            <input type="text" name="comment" class="form-control input-sm" required
                                   placeholder="Write a reply…">
                            <button type="submit" class="btn btn-primary btn-sm">Reply</button>
                        </div>
                    </form>

                    @if ($comment->replies->isNotEmpty())
                        <div class="reply-list" style="margin-top:8px">
                            @foreach ($comment->replies as $reply)
                                <div class="comment">
                                    <img src="{{ $reply->alumni?->avatar_url ?? asset('assets/img/profile.png') }}"
                                         class="avatar" width="28" height="28" alt="">
                                    <div style="flex:1">
                                        <div class="bubble">
                                            <div class="who">{{ $reply->alumni?->full_name ?? 'Former member' }}</div>
                                            <div>{{ $reply->comment }}</div>
                                        </div>
                                        <div style="font-size:12px;color:#65676b;padding:4px 12px">
                                            {{ $reply->date_replied ?: $reply->date_commented }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">No comments yet. Be the first.</p>
        @endforelse
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('click', '.reply-toggle', function (e) {
            e.preventDefault();
            $('#' + $(this).data('target')).toggle();
        });

        $(document).on('submit', 'form[data-confirm]', function (e) {
            if (!window.confirm($(this).data('confirm'))) e.preventDefault();
        });
    </script>
@endpush
