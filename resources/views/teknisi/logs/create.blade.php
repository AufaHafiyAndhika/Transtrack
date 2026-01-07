@extends('layouts.teknisi')

@section('title', 'Upload Laporan Kerja')
@section('header', 'Upload Laporan Kerja')

@section('content')
<div class="max-w-2xl">
    <!-- Project Info -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Proyek</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Customer</p>
                <p class="font-medium">{{ $project->customer_name }}</p>
            </div>
            <div>
                <p class="text-gray-500">Jenis Pekerjaan</p>
                <p class="font-medium">{{ $project->jenis_pekerjaan }}</p>
            </div>
            <div>
                <p class="text-gray-500">Wilayah</p>
                <p class="font-medium">{{ $project->wilayah }}</p>
            </div>
            <div>
                <p class="text-gray-500">Status Saat Ini</p>
                <span class="px-2 py-1 text-xs rounded-full {{ $project->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-orange-100 text-orange-800' }}">
                    {{ $project->status }}
                </span>
            </div>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Form Laporan Kerja</h3>
        
        <form method="POST" action="{{ route('teknisi.logs.store', $project) }}" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-6">
                <!-- Foto -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Hasil Kerja</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <input type="file" name="foto" accept="image/*" id="foto-input" class="hidden" onchange="previewImage(this)">
                        <div id="preview-container" class="hidden mb-4">
                            <img id="preview-image" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                        </div>
                        <label for="foto-input" class="cursor-pointer">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">Klik untuk upload foto</p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                        </label>
                    </div>
                    @error('foto')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Pekerjaan *</label>
                    <textarea name="catatan" rows="5" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        placeholder="Jelaskan detail pekerjaan yang telah dilakukan...">{{ old('catatan') }}</textarea>
                    @error('catatan')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengerjaan *</label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="Belum Selesai" {{ old('status') === 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                        <option value="Selesai" {{ old('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    <p class="text-xs text-gray-500 mt-1">Pilih "Selesai" jika pekerjaan sudah sepenuhnya selesai</p>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-6 flex items-center space-x-4">
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    Submit Laporan
                </button>
                <a href="{{ route('teknisi.projects.show', $project) }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview-image');
    const container = document.getElementById('preview-container');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

