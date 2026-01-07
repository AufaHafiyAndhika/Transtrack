@extends('layouts.teknisi')

@section('title', 'Riwayat Pekerjaan')
@section('header', 'Riwayat Pekerjaan Selesai')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <!-- Header with Search -->
    <div class="p-6 border-b border-gray-200">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..." 
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Cari</button>
            <a href="{{ route('teknisi.projects.history') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
        </form>
    </div>

    <!-- Projects List -->
    <div class="p-6">
        <div class="space-y-4">
            @forelse($projects as $project)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h4 class="font-semibold text-gray-800">{{ $project->customer_name }}</h4>
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Selesai</span>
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
                                <p class="text-gray-500">Tanggal</p>
                                <p class="font-medium">{{ $project->tanggal_pengerjaan->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Total Laporan</p>
                                <p class="font-medium">{{ $project->logs->count() }}</p>
                            </div>
                        </div>
                        
                        <!-- Show last log if exists -->
                        @if($project->logs->count() > 0)
                        @php $lastLog = $project->logs->last(); @endphp
                        <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-start space-x-3">
                                @if($lastLog->foto)
                                <img src="{{ asset('storage/' . $lastLog->foto) }}" alt="Foto" class="w-16 h-16 object-cover rounded-lg">
                                @endif
                                <div>
                                    <p class="text-sm text-gray-600">{{ Str::limit($lastLog->catatan, 150) }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $lastLog->uploaded_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <a href="{{ route('teknisi.projects.show', $project) }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-8">Belum ada riwayat pekerjaan selesai</p>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-gray-200">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection

