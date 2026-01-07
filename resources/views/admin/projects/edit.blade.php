@extends('layouts.admin')

@section('title', 'Edit Proyek')
@section('header', 'Edit Proyek')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST" action="{{ route('admin.projects.update', $project) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Customer *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $project->customer_name) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('customer_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Customer Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon *</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone', $project->customer_phone) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('customer_phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Wilayah -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Wilayah *</label>
                    <input type="text" name="wilayah" value="{{ old('wilayah', $project->wilayah) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('wilayah')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Jenis Pekerjaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Pekerjaan *</label>
                    <input type="text" name="jenis_pekerjaan" value="{{ old('jenis_pekerjaan', $project->jenis_pekerjaan) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('jenis_pekerjaan')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Teknisi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Teknisi *</label>
                    <select name="teknisi_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Teknisi</option>
                        @foreach($teknisiList as $teknisi)
                            <option value="{{ $teknisi->id }}" {{ old('teknisi_id', $project->teknisi_id) == $teknisi->id ? 'selected' : '' }}>{{ $teknisi->name }}</option>
                        @endforeach
                    </select>
                    @error('teknisi_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Tanggal Pengerjaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengerjaan *</label>
                    <input type="date" name="tanggal_pengerjaan" value="{{ old('tanggal_pengerjaan', $project->tanggal_pengerjaan->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('tanggal_pengerjaan')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="Pending" {{ old('status', $project->status) === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="On Progress" {{ old('status', $project->status) === 'On Progress' ? 'selected' : '' }}>On Progress</option>
                        <option value="Menunggu Review" {{ old('status', $project->status) === 'Menunggu Review' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="Selesai" {{ old('status', $project->status) === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Prioritas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas *</label>
                    <select name="prioritas" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="Low" {{ old('prioritas', $project->prioritas) === 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ old('prioritas', $project->prioritas) === 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('prioritas', $project->prioritas) === 'High' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('prioritas')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $project->deskripsi) }}</textarea>
                @error('deskripsi')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Buttons -->
            <div class="mt-6 flex items-center space-x-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Update Proyek
                </button>
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

