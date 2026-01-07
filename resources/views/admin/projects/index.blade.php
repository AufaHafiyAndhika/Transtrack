@extends('layouts.admin')

@section('title', 'Kelola Proyek')
@section('header', 'Kelola Proyek')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <!-- Header with Search and Filter -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Proyek
            </a>
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..." 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="On Progress" {{ request('status') === 'On Progress' ? 'selected' : '' }}>On Progress</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <select name="prioritas" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Prioritas</option>
                    <option value="Low" {{ request('prioritas') === 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ request('prioritas') === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ request('prioritas') === 'High' ? 'selected' : '' }}>High</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Filter</button>
                <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wilayah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pekerjaan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teknisi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Support</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prioritas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($projects as $project)
                <tr class="hover:bg-gray-50 {{ $project->isOwnedBy(auth()->id()) ? 'bg-blue-50' : '' }}">
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-medium text-gray-800">{{ $project->customer_name }}</p>
                            <p class="text-sm text-gray-500">{{ $project->customer_phone }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->wilayah }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->jenis_pekerjaan }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->teknisi->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="text-gray-600">{{ $project->admin->name ?? '-' }}</span>
                        @if($project->isOwnedBy(auth()->id()))
                            <span class="ml-1 px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded-full">Anda</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $project->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $project->status === 'On Progress' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $project->status === 'Selesai' ? 'bg-green-100 text-green-800' : '' }}">
                            {{ $project->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $project->prioritas === 'Low' ? 'bg-gray-100 text-gray-800' : '' }}
                            {{ $project->prioritas === 'Medium' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $project->prioritas === 'High' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $project->prioritas }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $project->tanggal_pengerjaan->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="Detail">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            @if($project->isOwnedBy(auth()->id()))
                            <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg" title="Edit">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Yakin hapus proyek ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-6 py-8 text-center text-gray-500">Tidak ada proyek ditemukan</td></tr>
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

