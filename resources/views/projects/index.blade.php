@extends('layouts.sidebar')


@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>All Projects</h2>
        @hasrole('SYSADMIN')

        <a href="{{ route('projects.create') }}" class="btn btn-primary">Create New Project</a>
        @endhasrole
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Start</th>
                <th>End</th>
                <th>Assigned</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td><a href="{{ route('projects.show', $project->id) }}">{{ $project->name }}</a></td>
                <td>{{ $project->status }}</td>
                <td>{{ $project->start_date }}</td>
                <td>{{ $project->end_date ?? '-' }}</td>
                <td>
                    {{ $project->assignedUsers->pluck('name')->join(', ') }}
                </td>
                  @hasanyrole('SYSADMIN|PROJECT MANAGER')
                <td>
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this project?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
                  @endhasrole
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection