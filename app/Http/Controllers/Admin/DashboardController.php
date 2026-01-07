<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Total proyek
        $totalProjects = Project::count();
        
        // Proyek berdasarkan status
        $pendingProjects = Project::byStatus('Pending')->count();
        $onProgressProjects = Project::byStatus('On Progress')->count();
        $selesaiProjects = Project::byStatus('Selesai')->count();
        
        // Proyek prioritas tinggi
        $highPriorityProjects = Project::byPrioritas('High')
            ->whereIn('status', ['Pending', 'On Progress'])
            ->count();
        
        // Total teknisi
        $totalTeknisi = User::role('teknisi')->where('is_active', true)->count();
        
        // Grafik jumlah pekerjaan per bulan berdasarkan tanggal pengerjaan
        $monthlyData = Project::select(
                DB::raw('MONTH(tanggal_pengerjaan) as month'),
                DB::raw('YEAR(tanggal_pengerjaan) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('tanggal_pengerjaan', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        
        $chartLabels = [];
        $chartData = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $months[$i - 1];
            $found = $monthlyData->firstWhere('month', $i);
            $chartData[] = $found ? $found->total : 0;
        }
        
        // Proyek terbaru
        $recentProjects = Project::with('teknisi')
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalProjects',
            'pendingProjects',
            'onProgressProjects',
            'selesaiProjects',
            'highPriorityProjects',
            'totalTeknisi',
            'chartLabels',
            'chartData',
            'recentProjects'
        ));
    }
}

