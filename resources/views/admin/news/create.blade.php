@extends('layouts.admin')

@section('title', 'Add News')
@section('heading', 'Add News')

@section('content')
    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.news._form', ['news' => null, 'submitLabel' => 'Publish'])
    </form>
@endsection
