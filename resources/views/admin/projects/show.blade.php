@extends('layouts.admin')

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
                    @if($project->isOwnedBy(auth()->id()) && $project->status !== 'Selesai')
                    <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 text-sm">Edit</a>
                    @endif
                    @if($project->status === 'Selesai')
                        <a href="{{ route('admin.projects.history') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Kembali</a>
                    @else
                        @if($project->status === 'Menunggu Review' && $project->isOwnedBy(auth()->id()))
                        <form action="{{ route('admin.projects.approve', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah pekerjaan ini sudah sesuai dan siap diselesaikan?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium shadow-sm transition-colors duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                ACC Pekerjaan
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Kembali</a>
                    @endif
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
                    <p class="text-sm text-gray-500 mb-1">Teknisi</p>
                    <p class="font-medium text-gray-800">{{ $project->teknisi->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Support</p>
                    <p class="font-medium text-gray-800">
                        {{ $project->admin->name ?? '-' }}
                        @if($project->isOwnedBy(auth()->id()))
                            <span class="ml-1 px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded-full">Anda</span>
                        @endif
                    </p>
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
                        {{ $project->status === 'Menunggu Review' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $project->status === 'Selesai' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ $project->status }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Prioritas</p>
                    <span class="px-3 py-1 text-xs font-medium rounded-full 
                        {{ $project->prioritas === 'Low' ? 'bg-gray-100 text-gray-800' : '' }}
                        {{ $project->prioritas === 'Medium' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $project->prioritas === 'High' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ $project->prioritas }}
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
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Log Hasil Kerja Teknisi</h3>
            <div class="space-y-4">
                @forelse($project->logs as $log)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-sm font-medium text-gray-800">{{ $log->teknisi->name ?? 'Teknisi' }}</span>
                                <span class="text-xs text-gray-500">{{ $log->uploaded_at->format('d M Y H:i') }}</span>
                                <span class="px-2 py-1 text-xs rounded-full {{ $log->status === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $log->status }}
                                </span>
                            </div>
                            <p class="text-gray-600">{{ $log->catatan }}</p>
                        </div>
                        @if($log->foto)
                        @if($log->foto)
                        <img src="{{ asset('storage/' . $log->foto) }}" 
                             alt="Foto" 
                             class="w-20 h-20 object-cover rounded-lg ml-4 cursor-pointer hover:opacity-80 transition" 
                             onclick="showImageModal('{{ asset('storage/' . $log->foto) }}')">
                        @endif
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada log dari teknisi</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Total Log</span>
                    <span class="font-semibold">{{ $project->logs->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Dibuat</span>
                    <span class="font-semibold">{{ $project->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Terakhir Update</span>
                    <span class="font-semibold">{{ $project->updated_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeImageModal()"></div>

        <!-- Center modal -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white p-2">
                <div class="flex justify-end mb-2">
                    <button type="button" class="text-gray-400 hover:text-gray-500 focus:outline-none" onclick="closeImageModal()">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex justify-center bg-gray-100 rounded-lg p-4">
                    <img id="modalImage" src="" alt="Full size" class="max-h-[80vh] object-contain">
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showImageModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('modalImage').src = '';
    }
    
    // Close on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeImageModal();
        }
    });
</script>
@endpush

