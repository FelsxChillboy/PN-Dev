@extends('layouts.admin')

@section('page_title', 'Visual')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
        <h2 class="font-semibold text-gray-900">Pengaturan Visual & Slider</h2>
        <p class="text-sm text-gray-500 mt-0.5">Atur tampilan hero section dan teks berjalan di halaman utama</p>
    </div>

    <form method="POST" action="{{ route('admin.visuals.update') }}" class="p-6">
        @csrf

        @php
            $fields = [
                'marquee' => ['label' => 'Teks Berjalan (Marquee)', 'type' => 'text', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                'herojudul' => ['label' => 'Judul Hero', 'type' => 'text', 'icon' => 'M3 5h12M9 3v2m0 4h6m0 0v6m0 0H9'],
                'herosub' => ['label' => 'Subjudul Hero', 'type' => 'text', 'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
                'hero1' => ['label' => 'Gambar Hero 1', 'type' => 'url', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                'hero2' => ['label' => 'Gambar Hero 2', 'type' => 'url', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                'hero3' => ['label' => 'Gambar Hero 3', 'type' => 'url', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($fields as $key => $field)
                @php $visual = $visuals->get($key)?->first(); @endphp
                <div class="p-4 rounded-xl border border-gray-100 bg-gray-50/30">
                    <label class="flex items-center space-x-2 font-medium text-gray-900 mb-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $field['icon'] }}"/></svg>
                        <span>{{ $field['label'] }}</span>
                    </label>
                    <input type="{{ $field['type'] }}" name="visuals[{{ $key }}]" value="{{ old('visuals.' . $key, $visual->value ?? '') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow"
                           placeholder="{{ $field['type'] === 'url' ? 'https://...' : 'Masukkan teks...' }}">
                    @if($key === 'marquee' && $visual?->value)
                        <div class="mt-2 p-2 bg-yellow-50 border border-yellow-100 rounded-lg">
                            <p class="text-xs text-yellow-700">Pratinjau: {{ $visual->value }}</p>
                        </div>
                    @endif
                    @if(str_starts_with($key, 'hero') && $visual?->value)
                        <div class="mt-2">
                            <img src="{{ $visual->value }}" class="h-20 rounded-lg border border-gray-200 object-cover" onerror="this.style.display='none'">
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Simpan Semua
            </button>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-gray-500 hover:text-blue-700 transition-colors">Lihat halaman utama →</a>
        </div>
    </form>
</div>
@endsection
