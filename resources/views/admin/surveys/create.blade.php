@extends('layouts.admin')

@section('title', 'New Survey')
@section('heading', 'New Survey')

@section('content')
    <form method="POST" action="{{ route('admin.surveys.store') }}">
        @csrf
        @include('admin.surveys._form', ['survey' => null, 'submitLabel' => 'Create Survey'])
    </form>
@endsection
