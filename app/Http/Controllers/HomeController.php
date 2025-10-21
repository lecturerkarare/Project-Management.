<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();

        $projects = Project::with('assignedUsers', 'creator')
            ->whereHas('assignedUsers', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->latest()
            ->get();

        $allStatuses = ['Planned', 'In Progress', 'Completed', 'On Hold'];
        $summaryData = Project::select('status')
            ->selectRaw('count(*) as total')
            ->groupBy('status')
            ->get();

        $summary = collect($allStatuses)->map(function ($status) use ($summaryData) {
            $found = $summaryData->firstWhere('status', $status);
            return (object) [
                'status' => $status,
                'total' => $found ? $found->total : 0,
            ];
        });

        return view('home', compact('projects', 'summary'));
    }
}