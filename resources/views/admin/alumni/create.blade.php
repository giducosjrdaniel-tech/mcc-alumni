@extends('layouts.admin')

@section('title', 'Add Alumni')
@section('heading', 'Add Alumni')

@section('content')
    <form method="POST" action="{{ route('admin.alumni.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.alumni._form', ['alumni' => null, 'submitLabel' => 'Save Alumni'])
    </form>
@endsection
