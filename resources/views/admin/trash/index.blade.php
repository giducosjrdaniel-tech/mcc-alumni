@extends('layouts.admin')

@section('title', 'Trash — ' . $label)
@section('heading', 'Trash')
@section('subheading', $label . ' — ' . number_format($items->total()) . ' archived item(s)')

@section('content')
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            @foreach (['alumni' => 'Alumni', 'news' => 'News', 'events' => 'Events', 'gallery' => 'Gallery', 'jobs' => 'Jobs', 'surveys' => 'Surveys'] as $key => $tab)
                <li class="{{ $type === $key ? 'active' : '' }}">
                    <a href="{{ route('admin.trash.index', $key) }}">
                        {{ $tab }} <small class="label bg-red">{{ $counts[$key] }}</small>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">
            @if ($items->total() > 0)
                <div class="clearfix" style="margin-bottom:12px">
                    <form method="POST" action="{{ route('admin.trash.restoreAll', $type) }}" style="display:inline"
                          data-confirm="Restore every archived {{ strtolower($label) }} record?">
                        @csrf
                        <button class="btn btn-success btn-sm"><i class="fa fa-undo"></i> Restore All</button>
                    </form>
                    <form method="POST" action="{{ route('admin.trash.purgeAll', $type) }}" style="display:inline"
                          data-confirm="Permanently delete every archived {{ strtolower($label) }} record? This cannot be undone.">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fa fa-times"></i> Empty Trash</button>
                    </form>
                </div>
            @endif

            <table class="table table-hover table-striped">
                <thead>
                    <tr><th>#</th><th>Item</th><th>Archived</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                @if ($type === 'alumni')
                                    {{ $item->full_name }}
                                    <div class="text-muted small">{{ $item->email }}</div>
                                @else
                                    {{ $item->{$titleColumn} }}
                                @endif
                            </td>
                            <td>{{ $item->deleted_at?->diffForHumans() }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.trash.restore', [$type, $item->id]) }}" style="display:inline">
                                    @csrf
                                    <button class="btn btn-xs btn-success"><i class="fa fa-undo"></i> Restore</button>
                                </form>
                                <form method="POST" action="{{ route('admin.trash.purge', [$type, $item->id]) }}" style="display:inline"
                                      data-confirm="Permanently delete this record? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-times"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Trash is empty.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $items->links() }}
        </div>
    </div>
@endsection
