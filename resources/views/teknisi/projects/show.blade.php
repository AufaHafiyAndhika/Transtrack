@extends('layouts.teknisi')

@section('title', 'Detail Proyek')
@section('header', 'Detail Proyek')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Project Details -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Informasi Proyek</h3>
                <div class="flex space-x-2">
                    @if($project->status !== 'Selesai')
                    <a href="{{ route('teknisi.logs.create', $project) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">Upload Laporan</a>
                    @endif
                    <a href="{{ route('teknisi.projects.active') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Kembali</a>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nama Customer</p>
                    <p class="font-medium text-gray-800">{{ $project->customer_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">No. Telepon</p>
                    <p class="font-medium text-gray-800">{{ $project->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Wilayah</p>
                    <p class="font-medium text-gray-800">{{ $project->wilayah }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Jenis Pekerjaan</p>
                    <p class="font-medium text-gray-800">{{ $project->jenis_pekerjaan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tanggal Pengerjaan</p>
                    <p class="font-medium text-gray-800">{{ $project->tanggal_pengerjaan->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status</p>
                    <span class="px-3 py-1 text-xs font-medium rounded-full 
                        {{ $project->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $project->status === 'On Progress' ? 'bg-orange-100 text-orange-800' : '' }}
                        {{ $project->status === 'Selesai' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ $project->status }}
                    </span>
                </div>
            </div>
            
            @if($project->deskripsi)
            <div class="mt-6">
                <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
                <p class="text-gray-800">{{ $project->deskripsi }}</p>
            </div>
            @endif
        </div>

        <!-- Project Logs -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Riwayat Laporan Kerja</h3>
            <div class="space-y-4">
                @forelse($project->logs as $log)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-xs text-gray-500">{{ $log->uploaded_at->format('d M Y H:i') }}</span>
                                <span class="px-2 py-1 text-xs rounded-full {{ $log->status === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $log->status }}
                                </span>
                            </div>
                            <p class="text-gray-600">{{ $log->catatan }}</p>
                        </div>
                        @if($log->foto)
                        <img src="{{ asset('storage/' . $log->foto) }}" alt="Foto" class="w-24 h-24 object-cover rounded-lg ml-4 cursor-pointer" onclick="window.open('{{ asset('storage/' . $log->foto) }}', '_blank')">
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada laporan kerja</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div>
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Prioritas</h3>
            <span class="px-4 py-2 text-sm font-medium rounded-full 
                {{ $project->prioritas === 'Low' ? 'bg-gray-100 text-gray-800' : '' }}
                {{ $project->prioritas === 'Medium' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $project->prioritas === 'High' ? 'bg-red-100 text-red-800' : '' }}">
                {{ $project->prioritas }}
            </span>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Total Laporan</span>
                    <span class="font-semibold">{{ $project->logs->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Dibuat</span>
                    <span class="font-semibold">{{ $project->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

