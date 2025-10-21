@extends('layouts.sidebar')


@section('content')
    <h1>Create Project</h1>
    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
        @csrf
        @include('projects._form')
    </form>
@endsection
