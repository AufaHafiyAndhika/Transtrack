@extends('layouts.admin')

@section('title', 'Riwayat Proyek')
@section('header', 'Riwayat Proyek Selesai')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <!-- Header with Search -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Proyek yang Telah Selesai</h3>
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..." 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Cari</button>
                <a href="{{ route('admin.projects.history') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wilayah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pekerjaan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teknisi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Mulai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Selesai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($projects as $project)
                @php
                    $tanggalMulai = $project->tanggal_pengerjaan;
                    $tanggalSelesai = $project->updated_at;
                    // Hitung durasi dalam hari, minimal 1 hari
                    $durasiJam = $tanggalMulai->diffInHours($tanggalSelesai);
                    $durasi = max(1, ceil($durasiJam / 24));
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-600 font-medium">#{{ $project->id }}</td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-medium text-gray-800">{{ $project->customer_name }}</p>
                            <p class="text-sm text-gray-500">{{ $project->customer_phone }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->wilayah }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->jenis_pekerjaan }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->teknisi->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $tanggalMulai->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $tanggalSelesai->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                            {{ $durasi }} hari
                        </span>
                    </td>
<td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="inline-flex items-center px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-lg" title="Detail">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                            @if($project->isOwnedBy(auth()->id()))
                            <a href="{{ route('admin.projects.edit', $project) }}" class="inline-flex items-center px-3 py-2 text-sm text-yellow-600 hover:bg-yellow-50 rounded-lg" title="Edit">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 00-2-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
                                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-6 py-8 text-center text-gray-500">Tidak ada riwayat proyek selesai</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-gray-200">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection

