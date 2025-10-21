<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $project->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <div class="row">
        <div class="col-md-6">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date ?? '') }}">
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach(['Planned', 'In Progress', 'Completed', 'On Hold'] as $status)
        <option value="{{ $status }}" {{ old('status', $project->status ?? '') == $status ? 'selected' : '' }}>
            {{ $status }}
        </option>

        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Assign Users</label>
    <select name="assigned_to[]" multiple class="form-control">
        @foreach($users as $user)
        <option value="{{ $user->id }}" {{ in_array($user->id, old('assigned_to', $project->assignedUsers->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
            {{ $user->name }}
        </option>
        @endforeach
    </select>

</div>

<div class="mb-3">
    <label class="form-label">Upload File (optional)</label>
    <input type="file" name="file" class="form-control">
    @if(isset($project) && $project->file_path)
    <small>Current: <a href="{{ asset('storage/' . $project->file_path) }}" target="_blank">View File</a></small>
    @endif
</div>

<button class="btn btn-success">{{ $button }}</button>
<a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>