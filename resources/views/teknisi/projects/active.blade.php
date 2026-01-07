@extends('layouts.teknisi')

@section('title', 'Pekerjaan Aktif')
@section('header', 'Daftar Pekerjaan Aktif')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <!-- Header with Search -->
    <div class="p-6 border-b border-gray-200">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..." 
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                <option value="">Semua Status</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="On Progress" {{ request('status') === 'On Progress' ? 'selected' : '' }}>On Progress</option>
            </select>
            <select name="prioritas" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                <option value="">Semua Prioritas</option>
                <option value="Low" {{ request('prioritas') === 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ request('prioritas') === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ request('prioritas') === 'High' ? 'selected' : '' }}>High</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Filter</button>
            <a href="{{ route('teknisi.projects.active') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
        </form>
    </div>

    <!-- Projects List -->
    <div class="p-6">
        <div class="space-y-4">
            @forelse($projects as $project)
            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h4 class="font-semibold text-gray-800">{{ $project->customer_name }}</h4>
                            <span class="px-2 py-1 text-xs rounded-full {{ $project->prioritas === 'High' ? 'bg-red-100 text-red-800' : ($project->prioritas === 'Medium' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $project->prioritas }}
                            </span>
                            <span class="px-2 py-1 text-xs rounded-full {{ $project->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-orange-100 text-orange-800' }}">
                                {{ $project->status }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Jenis Pekerjaan</p>
                                <p class="font-medium">{{ $project->jenis_pekerjaan }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Wilayah</p>
                                <p class="font-medium">{{ $project->wilayah }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Telepon</p>
                                <p class="font-medium">{{ $project->customer_phone }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Tanggal</p>
                                <p class="font-medium">{{ $project->tanggal_pengerjaan->format('d M Y') }}</p>
                            </div>
                        </div>
                        @if($project->deskripsi)
                        <p class="text-sm text-gray-600 mt-2">{{ Str::limit($project->deskripsi, 100) }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-2">{{ $project->logs->count() }} laporan</p>
                    </div>
                    <div class="flex flex-col space-y-2 ml-4">
                        <a href="{{ route('teknisi.logs.create', $project) }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 text-center">
                            Upload Laporan
                        </a>
                        <a href="{{ route('teknisi.projects.show', $project) }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 text-center">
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

    <!-- Pagination -->
    <div class="p-6 border-t border-gray-200">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection

