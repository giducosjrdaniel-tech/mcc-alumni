@extends('layouts.admin')

@section('title', 'New Album')
@section('heading', 'New Album')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="box box-primary">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label>Album Name *</label>
                        <input type="text" name="gallery_name" class="form-control" required value="{{ old('gallery_name') }}">
                    </div>
                    <div class="form-group">
                        <label>Cover Photo</label>
                        <input type="file" name="cover" accept="image/*">
                    </div>
                </div>
                <div class="box-footer text-right">
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Album</button>
                </div>
            </form>
        </div>
    </div>
@endsection
