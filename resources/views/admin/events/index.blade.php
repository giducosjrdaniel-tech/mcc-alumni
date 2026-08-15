@extends('layouts.admin')

@section('title', 'Events')
@section('heading', 'Events')
@section('subheading', number_format($events->total()) . ' event(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Event</a>
            <form method="GET" class="pull-right form-inline">
                <input type="text" name="q" class="form-control input-sm" placeholder="Search title…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr><th style="width:90px">Image</th><th>Title</th><th>Date</th><th>Venue</th><th>Attending</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td><img src="{{ $event->image_url_full }}" width="70" height="46" style="object-fit:cover" alt=""></td>
                            <td><strong>{{ $event->event_title }}</strong></td>
                            <td>{{ $event->event_date }}</td>
                            <td>{{ $event->event_venue ?: '—' }}</td>
                            <td><span class="badge bg-green">{{ $event->participations_count }}</span></td>
                            <td class="text-right">
                                <a href="{{ route('events.show', $event) }}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-eye"></i></a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" style="display:inline"
                                      data-confirm="Move this event to trash?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No events yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box-footer">{{ $events->links() }}</div>
    </div>
@endsection
