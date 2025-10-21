@extends('layouts.sidebar')

@section('content')
<div class="container">
    <h2>{{ $project->name }}</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Description:</strong> {{ $project->description }}</p>
                <p><strong>Status:</strong> {{ $project->status }}</p>
                <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') }}</p>
                <p><strong>End Date:</strong> {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '-' }}</p>
                <p><strong>Assigned Users:</strong> {{ $project->assignedUsers->pluck('name')->join(', ') }}</p>
                <p><strong>Created By:</strong> {{ $project->creator->name ?? '-' }}</p>

            </div>
            <div class="col-md-6">
                <h4>Attached Files</h4>
                <ul>
                    @forelse($project->files as $file)
                    <li>
                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                            {{ basename($file->file_path) }}
                        </a>
                    </li>
                    @empty
                    <li>No files uploaded yet.</li>
                    @endforelse
                </ul>

                <hr>
                <h4>Upload New Files</h4>
                <form action="{{ route('project.files.upload', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="files[]" class="form-control" multiple>
                    </div>
                    <button type="submit" class="btn btn-success">Upload Files</button>
                </form>


            </div>
        </div>
    </div>

    <hr>

    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection