@extends('layouts.sidebar')

@section('content')

<div class="container">
    <div class="row mb-4">
        @if(isset($summary) && !$summary->isEmpty())
        @foreach($summary as $item)
        @if(in_array($item->status, ['Planned', 'In Progress', 'Completed', 'On Hold']))
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white 
                            {{ ($item->status == 'Planned' ? 'bg-info' : 
                               ($item->status == 'In Progress' ? 'bg-primary' : 
                               ($item->status == 'Completed' ? 'bg-success' : 
                               ($item->status == 'On Hold' ? 'bg-warning' : 'bg-secondary')))) }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->status }}</h5>
                    <p class="card-text">{{ $item->total }} {{ Str::plural('Project', $item->total) }}</p>
                </div>
            </div>
        </div>
        @endif
        @endforeach
        @else
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <p>No projects available.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
    <!-- My Projects Section -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h2>My Projects</h2>
        </div>
        <div class="card-body">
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
                    @forelse($projects as $project)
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
                        @endhasanyrole
                        e
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No projects assigned to you.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection