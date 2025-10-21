@extends('layouts.sidebar')

@section('content')
<div class="container">
    <h2>Edit User</h2>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password (optional)</label>
            <input name="password" class="form-control" type="password">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm New Password</label>
            <input name="password_confirmation" class="form-control" type="password">
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="">-- None --</option>
                @foreach($roles as $role)
                <option value="{{ $role }}"
                    @if(in_array($role, $user->roles->pluck('name')->toArray())) selected @endif>
                    {{ $role }}
                </option>
                @endforeach


            </select>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection