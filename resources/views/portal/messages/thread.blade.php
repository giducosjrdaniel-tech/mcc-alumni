@extends('layouts.portal')

@section('title', 'Chat with ' . $partner->firstname)

@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel-card">
                <div class="head">
                    <a href="{{ route('portal.messages.index') }}" style="color:#65676b"><i class="fa fa-arrow-left"></i></a>
                    <img src="{{ $partner->avatar_url }}" class="avatar" width="30" height="30" style="margin:0 6px" alt="">
                    {{ $partner->full_name }}
                </div>

                <div class="body" id="thread" style="height:440px;overflow-y:auto;background:#f7f8fa">
                    @foreach ($messages as $message)
                        <div style="display:flex;margin-bottom:10px;justify-content:{{ $message->senderId === auth()->id() ? 'flex-end' : 'flex-start' }}">
                            <div style="max-width:70%;padding:8px 13px;border-radius:16px;
                                        background:{{ $message->senderId === auth()->id() ? '#2f6ea5' : '#e4e6eb' }};
                                        color:{{ $message->senderId === auth()->id() ? '#fff' : '#1c1e21' }}">
                                {{ $message->content }}
                                <div style="font-size:11px;opacity:.75;margin-top:3px">{{ $message->timestamp }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="body" style="border-top:1px solid #eef0f3">
                    <form id="sendForm">
                        <div style="display:flex;gap:8px">
                            <input type="text" id="messageInput" class="form-control" placeholder="Write a message…" required autocomplete="off">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const threadUrl = '{{ route('portal.messages.thread', $partner) }}';
        const sendUrl = '{{ route('portal.messages.send', $partner) }}';
        const box = document.getElementById('thread');
        let lastId = {{ $messages->last()?->id ?? 0 }};

        function scrollToEnd() { box.scrollTop = box.scrollHeight; }
        scrollToEnd();

        function render(messages) {
            box.innerHTML = messages.map(function (m) {
                const mine = m.mine;
                return '<div style="display:flex;margin-bottom:10px;justify-content:' + (mine ? 'flex-end' : 'flex-start') + '">' +
                    '<div style="max-width:70%;padding:8px 13px;border-radius:16px;background:' +
                    (mine ? '#2f6ea5' : '#e4e6eb') + ';color:' + (mine ? '#fff' : '#1c1e21') + '">' +
                    $('<div>').text(m.content).html() +
                    '<div style="font-size:11px;opacity:.75;margin-top:3px">' + (m.timestamp || '') + '</div>' +
                    '</div></div>';
            }).join('');
        }

        // Poll for new lines; only repaint when the newest id changes.
        function poll() {
            $.getJSON(threadUrl, function (data) {
                const newest = data.messages.length ? data.messages[data.messages.length - 1].id : 0;
                if (newest !== lastId) {
                    lastId = newest;
                    render(data.messages);
                    scrollToEnd();
                }
            });
        }

        setInterval(poll, 5000);

        $('#sendForm').on('submit', function (e) {
            e.preventDefault();
            const input = $('#messageInput');
            const content = input.val().trim();
            if (!content) return;

            $.post(sendUrl, { content: content }, function () {
                input.val('');
                poll();
            });
        });
    </script>
@endpush
