@extends('layouts.admin')

@section('title', 'Blocked IPs')
@section('heading', 'Blocked IP Addresses')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left"></i> Back to logs
                    </a>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>IP Address</th><th>Reason</th><th>Blocked</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($blocked as $entry)
                                <tr>
                                    <td><code>{{ $entry->ip_address }}</code></td>
                                    <td>{{ $entry->reason ?: '—' }}</td>
                                    <td>{{ $entry->created_at?->diffForHumans() }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.logs.unblock', $entry) }}"
                                              data-confirm="Unblock this address?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-success">Unblock</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center">No addresses are blocked.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $blocked->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.logs.block') }}" class="box box-danger">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Block an Address</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>IP Address *</label>
                        <input type="text" name="ip_address" class="form-control" placeholder="203.0.113.45" required>
                    </div>
                    <div class="form-group">
                        <label>Reason</label>
                        <input type="text" name="reason" class="form-control" placeholder="Repeated failed logins">
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-danger">Block</button></div>
            </form>
        </div>
    </div>
@endsection
