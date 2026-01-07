@extends('layouts.teknisi')

@section('title', 'Dashboard')
@section('header', 'Dashboard Teknisi')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Pending -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Pekerjaan Pending</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $pendingProjects }}</p>
            </div>
            <div class="h-12 w-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- On Progress -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Sedang Dikerjakan</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $activeProjects }}</p>
            </div>
            <div class="h-12 w-12 bg-orange-100 rounded-full flex items-center justify-center">
                <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Selesai Bulan Ini -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Selesai Bulan Ini</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $completedThisMonth }}</p>
            </div>
            <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Prioritas Tinggi -->
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Prioritas Tinggi</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $highPriorityProjects }}</p>
            </div>
            <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Recent Projects -->
<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Pekerjaan Terbaru</h3>
        <a href="{{ route('teknisi.projects.active') }}" class="text-sm text-green-600 hover:text-green-800">Lihat Semua</a>
    </div>
    
    <div class="space-y-4">
        @forelse($assignedProjects as $project)
        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h4 class="font-medium text-gray-800">{{ $project->customer_name }}</h4>
                        <span class="px-2 py-1 text-xs rounded-full {{ $project->prioritas === 'High' ? 'bg-red-100 text-red-800' : ($project->prioritas === 'Medium' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $project->prioritas }}
                        </span>
                        <span class="px-2 py-1 text-xs rounded-full 
                            {{ $project->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $project->status === 'On Progress' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $project->status === 'Menunggu Review' ? 'bg-purple-100 text-purple-800' : '' }}">
                            {{ $project->status }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">{{ $project->jenis_pekerjaan }} - {{ $project->wilayah }}</p>
                    <p class="text-xs text-gray-400 mt-1">Tanggal: {{ $project->tanggal_pengerjaan->format('d M Y') }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('teknisi.logs.create', $project) }}" class="px-3 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                        Upload Laporan
                    </a>
                    <a href="{{ route('teknisi.projects.show', $project) }}" class="px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                        Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-8">Tidak ada pekerjaan aktif</p>
        @endforelse
    </div>
</div>
@endsection

