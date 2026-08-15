@extends('layouts.admin')

@section('title', 'Mobile App Builds')
@section('heading', 'Mobile App Builds')
@section('subheading', 'APK releases available to alumni')

@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-body table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Version</th><th>Published</th><th>Download</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @forelse ($versions as $version)
                                <tr>
                                    <td><strong>{{ $version->version }}</strong></td>
                                    <td>{{ $version->timestamp }}</td>
                                    <td>
                                        @if ($version->download_url)
                                            <a href="{{ $version->download_url }}" class="btn btn-xs btn-success"><i class="fa fa-download"></i> APK</a>
                                        @else
                                            <span class="text-muted">No file</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.app-versions.destroy', $version) }}"
                                              data-confirm="Delete this build?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center">No builds published yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $versions->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <form method="POST" action="{{ route('admin.app-versions.store') }}" enctype="multipart/form-data" class="box box-success">
                @csrf
                <div class="box-header with-border"><h3 class="box-title">Publish Build</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Version *</label>
                        <input type="text" name="version" class="form-control" placeholder="1.4.0" required>
                    </div>
                    <div class="form-group">
                        <label>APK File *</label>
                        <input type="file" name="apk" accept=".apk,.zip" required>
                        <p class="help-block">Up to 200 MB.</p>
                    </div>
                </div>
                <div class="box-footer text-right"><button class="btn btn-primary">Publish</button></div>
            </form>
        </div>
    </div>
@endsection
