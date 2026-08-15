@extends('layouts.admin')

@section('title', 'Album Photos')
@section('heading', $album->gallery_name)
@section('subheading', $images->count() . ' photo(s)')

@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back to albums</a>
        </div>

        <form method="POST" action="{{ route('admin.gallery.images.store', $album) }}" enctype="multipart/form-data" class="box-body">
            @csrf
            <div class="form-group">
                <label>Add Photos</label>
                <input type="file" name="images[]" accept="image/*" multiple required>
                <p class="help-block">Select several files at once. Up to 8 MB each.</p>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Upload</button>
        </form>
    </div>

    <div class="box box-default">
        <div class="box-body">
            <div class="row">
                @forelse ($images as $image)
                    <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:15px">
                        <div class="thumbnail" style="margin-bottom:0">
                            <img src="{{ $image->url }}" style="height:150px;width:100%;object-fit:cover" alt="">
                            <div class="caption text-right">
                                <form method="POST" action="{{ route('admin.gallery.images.destroy', $image) }}"
                                      data-confirm="Delete this photo permanently?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-xs-12 text-center text-muted">This album has no photos yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
