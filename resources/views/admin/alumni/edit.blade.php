@extends('layouts.admin')

@section('title', 'Edit Alumni')
@section('heading', 'Edit Alumni')
@section('subheading', $alumni->full_name)

@section('content')
    <form method="POST" action="{{ route('admin.alumni.update', $alumni) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.alumni._form', ['submitLabel' => 'Update Alumni'])
    </form>
@endsection
