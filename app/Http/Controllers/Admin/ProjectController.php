<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     * Admin can see all projects from all admins.
     */
    public function index(Request $request)
    {
        $query = Project::with(['teknisi', 'admin']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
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

        // Filter by teknisi
        if ($request->filled('teknisi_id')) {
            $query->byTeknisi($request->teknisi_id);
        }

        // Filter by admin (pengawas)
        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        $projects = $query->latest()->paginate(10);
        $teknisiList = User::role('teknisi')->where('is_active', true)->get();
        $adminList = User::role('admin')->where('is_active', true)->get();

        return view('admin.projects.index', compact('projects', 'teknisiList', 'adminList'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $teknisiList = User::role('teknisi')->where('is_active', true)->get();
        return view('admin.projects.create', compact('teknisiList'));
    }

    /**
     * Store a newly created project.
     * Automatically assign the logged-in admin as the project owner.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'wilayah' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:255',
            'teknisi_id' => 'required|exists:users,id',
            'status' => 'required|in:Pending,On Progress,Selesai,Menunggu Review',
            'prioritas' => 'required|in:Low,Medium,High',
            'tanggal_pengerjaan' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        // Automatically assign current admin as the owner
        $validated['admin_id'] = auth()->id();

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil ditambahkan!');
    }

    /**
     * Display the specified project.
     * All admins can view any project.
     */
    public function show(Project $project)
    {
        $project->load(['teknisi', 'admin', 'logs.teknisi']);
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     * Only the owner admin can edit.
     */
    public function edit(Project $project)
    {
        // Check if current admin is the owner
        if (!$project->isOwnedBy(auth()->id())) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengedit proyek ini!');
        }

        $teknisiList = User::role('teknisi')->where('is_active', true)->get();
        return view('admin.projects.edit', compact('project', 'teknisiList'));
    }

    /**
     * Update the specified project.
     * Only the owner admin can update.
     */
    public function update(Request $request, Project $project)
    {
        // Check if current admin is the owner
        if (!$project->isOwnedBy(auth()->id())) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Anda tidak memiliki akses untuk mengedit proyek ini!');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'wilayah' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:255',
            'teknisi_id' => 'required|exists:users,id',
            'status' => 'required|in:Pending,On Progress,Selesai,Menunggu Review',
            'prioritas' => 'required|in:Low,Medium,High',
            'tanggal_pengerjaan' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil diperbarui!');
    }

    /**
     * Remove the specified project.
     * Only the owner admin can delete.
     */
    public function destroy(Project $project)
    {
        // Check if current admin is the owner
        if (!$project->isOwnedBy(auth()->id())) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus proyek ini!');
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }

    /**
     * Display history of completed projects.
     */
    public function history(Request $request)
    {
        $query = Project::with(['teknisi', 'admin'])
            ->where('status', 'Selesai');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%")
                  ->orWhere('jenis_pekerjaan', 'like', "%{$search}%");
            });
        }

        $projects = $query->latest('updated_at')->paginate(10);

        return view('admin.projects.history', compact('projects'));
    }
    /**
     * Approve the project (set status to Selesai).
     */
    public function approve(Project $project)
    {
        // Check if current admin is the owner
        if (!$project->isOwnedBy(auth()->id())) {
            return redirect()->route('admin.projects.index')
                ->with('error', 'Anda tidak memiliki akses untuk menyetujui proyek ini!');
        }

        $project->update(['status' => 'Selesai']);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Proyek berhasil disetujui dan ditandai selesai!');
    }
}

