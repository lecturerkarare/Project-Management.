@extends('layouts.sidebar')

@section('content')
<div class="container">
    <h2 class="mb-4">Create New Role</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oops!</strong> Please fix the errors below:
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('roles.store') }}" method="POST" class="card shadow-sm p-4">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Role Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g., Project Manager" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-success">Create Role</button>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-secondary">Cancel</a>
        </div>

    </form>
</div>
@endsection