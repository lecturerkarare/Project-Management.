<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'created_by',
    'description',
    'start_date',
    'end_date',
    'status',
    'file_path'
];

public function assignedUsers()
{
    return $this->belongsToMany(User::class, 'project_user', 'project_id', 'user_id');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
    
}
public function files()
{
    return $this->hasMany(ProjectFile::class);
}
}
