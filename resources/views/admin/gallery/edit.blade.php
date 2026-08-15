@extends('layouts.admin')

@section('title', 'Edit Album')
@section('heading', 'Edit Album')
@section('subheading', $album->gallery_name)

@section('content')
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="{{ route('admin.gallery.update', $album) }}" enctype="multipart/form-data" class="box box-primary">
                @csrf @method('PUT')
                <div class="box-body">
                    <div class="form-group">
                        <label>Album Name *</label>
                        <input type="text" name="gallery_name" class="form-control" required
                               value="{{ old('gallery_name', $album->gallery_name) }}">
                    </div>
                    <div class="form-group">
                        <label>Cover Photo</label>
                        <img src="{{ $album->cover_url }}" class="img-responsive" style="max-height:180px;margin-bottom:8px" alt="">
                        <input type="file" name="cover" accept="image/*">
                    </div>
                </div>
                <div class="box-footer text-right">
                    <a href="{{ route('admin.gallery.images', $album) }}" class="btn btn-default">Manage Photos</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
