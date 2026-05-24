@extends('layouts.admin')

@section('page_title', 'Edit Pengurus')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Edit Pengurus</h2>
            <a href="{{ route('admin.management.index') }}" class="text-sm text-gray-500 hover:text-blue-700 transition-colors">Kembali</a>
        </div>
        <form method="POST" action="{{ route('admin.management.update', $management) }}" enctype="multipart/form-data" class="p-6">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $management->name) }}" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                    <select name="position" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="Ketua" {{ old('position', $management->position) === 'Ketua' ? 'selected' : '' }}>Ketua</option>
                        <option value="Wakil Ketua" {{ old('position', $management->position) === 'Wakil Ketua' ? 'selected' : '' }}>Wakil Ketua</option>
                        <option value="Sekretaris" {{ old('position', $management->position) === 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                        <option value="Wakil Sekretaris" {{ old('position', $management->position) === 'Wakil Sekretaris' ? 'selected' : '' }}>Wakil Sekretaris</option>
                        <option value="Bendahara" {{ old('position', $management->position) === 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                        <option value="Wakil Bendahara" {{ old('position', $management->position) === 'Wakil Bendahara' ? 'selected' : '' }}>Wakil Bendahara</option>
                    </select>
                    @error('position') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">eKTA <span class="text-gray-400 font-normal">(untuk validasi admin)</span></label>
                    <input type="text" name="ekta" value="{{ old('ekta', $management->ekta) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                    @error('ekta') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $management->display_order) }}" min="0" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                    @error('display_order') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <div class="flex items-center h-full pt-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $management->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-900 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                    @if($management->photo)
                        <div class="mb-3">
                            <img src="{{ $management->photo_url }}" alt="{{ $management->name }}" class="w-20 h-20 object-cover rounded-full border border-gray-200 shadow-sm">
                            <p class="text-xs text-gray-400 mt-1">Foto saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="photo" accept="image/jpeg,image/png" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti foto. Maks 2MB.</p>
                    @error('photo') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Update
                </button>
                <a href="{{ route('admin.management.index') }}" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
