@extends('layouts.admin')

@section('title', 'Add Event')
@section('heading', 'Add Event')

@section('content')
    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.events._form', ['event' => null, 'submitLabel' => 'Create Event'])
    </form>
@endsection
