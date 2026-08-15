@extends('layouts.portal')

@section('title', $album->gallery_name)

@section('content')
    <div class="panel-card">
        <div class="head">
            <a href="{{ route('portal.gallery.index') }}" style="color:#65676b"><i class="fa fa-arrow-left"></i></a>
            {{ $album->gallery_name }}
        </div>
        <div class="body">
            <div class="row">
                @forelse ($album->images as $image)
                    <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:16px">
                        <a href="{{ $image->url }}" target="_blank">
                            <img src="{{ $image->url }}" style="width:100%;height:165px;object-fit:cover;border-radius:6px" alt="">
                        </a>
                    </div>
                @empty
                    <div class="col-xs-12 text-muted text-center">This album has no photos yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
