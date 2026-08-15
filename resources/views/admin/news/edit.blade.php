@extends('layouts.admin')

@section('title', 'Edit News')
@section('heading', 'Edit News')
@section('subheading', $news->news_title)

@section('content')
    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.news._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
