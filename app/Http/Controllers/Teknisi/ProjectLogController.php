<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectLogController extends Controller
{
    /**
     * Show the form for creating a new log entry.
     */
    public function create(Project $project)
    {
        // Ensure teknisi can only add logs to their own projects
        if ($project->teknisi_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('teknisi.logs.create', compact('project'));
    }

    /**
     * Store a newly created log entry.
     */
    public function store(Request $request, Project $project)
    {
        // Ensure teknisi can only add logs to their own projects
        if ($project->teknisi_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'catatan' => 'required|string',
            'status' => 'required|in:Belum Selesai,Selesai',
        ]);
        
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('projects', 'public');
        }
        
        ProjectLog::create([
            'project_id' => $project->id,
            'teknisi_id' => auth()->id(),
            'foto' => $fotoPath,
            'catatan' => $validated['catatan'],
            'status' => $validated['status'],
            'uploaded_at' => now(),
        ]);
        
        // Update project status if log status is "Selesai"
        if ($validated['status'] === 'Selesai') {
            $project->update(['status' => 'Menunggu Review']);
        } elseif ($project->status === 'Pending') {
            $project->update(['status' => 'On Progress']);
        }
        
        return redirect()->route('teknisi.projects.show', $project)
            ->with('success', 'Laporan kerja berhasil ditambahkan!');
    }

    /**
     * Display the specified log entry.
     */
    public function show(ProjectLog $log)
    {
        // Ensure teknisi can only view their own logs
        if ($log->teknisi_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $log->load(['project', 'teknisi']);
        
        return view('teknisi.logs.show', compact('log'));
    }
}

