@extends('layouts.sidebar')


@section('content')
    <h1>Edit Project</h1>
    <form method="POST" action="{{ route('projects.update', $project->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('projects._form')
    </form>
@endsection
