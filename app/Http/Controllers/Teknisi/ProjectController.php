<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display list of active projects (Pending / On Progress).
     */
    public function active(Request $request)
    {
        $user = auth()->user();
        
        $query = Project::byTeknisi($user->id)
            ->whereIn('status', ['Pending', 'On Progress'])
            ->with('logs');
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%")
                  ->orWhere('jenis_pekerjaan', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        
        // Filter by prioritas
        if ($request->filled('prioritas')) {
            $query->byPrioritas($request->prioritas);
        }
        
        $projects = $query->latest()->paginate(10);
        
        return view('teknisi.projects.active', compact('projects'));
    }

    /**
     * Display history of completed projects.
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        
        $query = Project::byTeknisi($user->id)
            ->byStatus('Selesai')
            ->with('logs');
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%")
                  ->orWhere('jenis_pekerjaan', 'like', "%{$search}%");
            });
        }
        
        $projects = $query->latest()->paginate(10);
        
        return view('teknisi.projects.history', compact('projects'));
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        // Ensure teknisi can only view their own projects
        if ($project->teknisi_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $project->load('logs.teknisi');
        
        return view('teknisi.projects.show', compact('project'));
    }
}

