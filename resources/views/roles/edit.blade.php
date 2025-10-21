@extends('layouts.sidebar')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Role</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oops!</strong> Please fix the errors below:
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
            @ul>
    </div>
    @endif

    <form action="{{ route('roles.update', $role->id) }}" method="POST" class="card shadow-sm p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Role Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="form-control" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-primary">Update Role</button>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>

    </form>
</div>
@endsection