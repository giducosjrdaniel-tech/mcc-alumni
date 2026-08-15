@extends('layouts.admin')

@section('title', 'Edit Survey')
@section('heading', 'Edit Survey')
@section('subheading', $survey->survey_title)

@section('content')
    <form method="POST" action="{{ route('admin.surveys.update', $survey) }}">
        @csrf @method('PUT')
        @include('admin.surveys._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
