<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the teknisi dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        // List proyek yang ditugaskan
        $assignedProjects = Project::byTeknisi($user->id)
            ->whereIn('status', ['Pending', 'On Progress', 'Menunggu Review'])
            ->with('logs')
            ->latest()
            ->get();
        
        // Status pekerjaan aktif
        $activeProjects = Project::byTeknisi($user->id)
            ->byStatus('On Progress')
            ->count();
        
        // Pekerjaan pending
        $pendingProjects = Project::byTeknisi($user->id)
            ->byStatus('Pending')
            ->count();
        
        // Jumlah pekerjaan selesai bulan ini
        $completedThisMonth = Project::byTeknisi($user->id)
            ->byStatus('Selesai')
            ->whereMonth('updated_at', Carbon::now()->month)
            ->whereYear('updated_at', Carbon::now()->year)
            ->count();
        
        // Total pekerjaan selesai
        $totalCompleted = Project::byTeknisi($user->id)
            ->byStatus('Selesai')
            ->count();
        
        // Proyek prioritas tinggi
        $highPriorityProjects = Project::byTeknisi($user->id)
            ->byPrioritas('High')
            ->whereIn('status', ['Pending', 'On Progress'])
            ->count();
        
        return view('teknisi.dashboard', compact(
            'assignedProjects',
            'activeProjects',
            'pendingProjects',
            'completedThisMonth',
            'totalCompleted',
            'highPriorityProjects'
        ));
    }
}

