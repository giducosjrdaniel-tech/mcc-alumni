@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('heading', 'Activity Logs')
@section('subheading', number_format($logs->total()) . ' entries')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <form method="GET" class="form-inline">
                <select name="type" class="form-control input-sm">
                    <option value="">All types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                <input type="text" name="q" class="form-control input-sm" placeholder="User or IP…" value="{{ $filters['q'] ?? '' }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>

            <div class="pull-right">
                <a href="{{ route('admin.logs.blocked') }}" class="btn btn-warning btn-sm"><i class="fa fa-ban"></i> Blocked IPs</a>
                <form method="POST" action="{{ route('admin.logs.clear') }}" style="display:inline"
                      data-confirm="Delete every log entry? This cannot be undone.">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Clear Log</button>
                </form>
            </div>
        </div>

        <div class="box-body table-responsive">
            <table class="table table-striped table-condensed">
                <thead>
                    <tr><th>When</th><th>Type</th><th>User</th><th>IP</th><th>Browser</th><th>Device</th><th>Details</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td style="white-space:nowrap">{{ $log->timestamp ?: $log->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <span class="label label-{{ $log->type === 'login_attempt' ? 'danger' : ($log->type === 'delete' || $log->type === 'purge' ? 'warning' : 'primary') }}">
                                    {{ $log->type }}
                                </span>
                            </td>
                            <td>{{ $log->username ?: '—' }}</td>
                            <td>
                                {{ $log->ip ?: '—' }}
                                @if ($log->latitude)
                                    <a href="https://maps.google.com/?q={{ $log->latitude }},{{ $log->longitude }}" target="_blank"
                                       title="View location"><i class="fa fa-map-marker"></i></a>
                                @endif
                            </td>
                            <td>{{ $log->browser ?: '—' }}</td>
                            <td>{{ $log->device ?: '—' }}</td>
                            <td>
                                {{ $log->details ?: '—' }}
                                @if ($log->attempts > 0)
                                    <span class="label label-danger">{{ $log->attempts }} attempts</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No log entries.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box-footer">{{ $logs->links() }}</div>
    </div>
@endsection
