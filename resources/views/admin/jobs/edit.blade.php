@extends('layouts.admin')

@section('title', 'Edit Job')
@section('heading', 'Edit Job')
@section('subheading', $job->job_title)

@section('content')
    <form method="POST" action="{{ route('admin.jobs.update', $job) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.jobs._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
