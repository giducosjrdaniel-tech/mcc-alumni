@extends('layouts.admin')

@section('title', 'Edit Event')
@section('heading', 'Edit Event')
@section('subheading', $event->event_title)

@section('content')
    <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.events._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
