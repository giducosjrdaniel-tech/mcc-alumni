@extends('layouts.admin')

@section('title', 'Post Job')
@section('heading', 'Post Job')

@section('content')
    <form method="POST" action="{{ route('admin.jobs.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.jobs._form', ['job' => null, 'submitLabel' => 'Publish Job'])
    </form>
@endsection
