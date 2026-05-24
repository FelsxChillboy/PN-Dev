@extends('layouts.app')

@section('title', 'Profil Saya - PAC PAGAR NUSA KEMANG')

@section('content')
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white mb-10">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-14 md:py-16 md:px-12">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-5">
                <div class="p-4 bg-white/10 rounded-2xl backdrop-blur-sm">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold">Profil Saya</h1>
                    <p class="text-lg text-blue-200 mt-1">Informasi keanggotaan PSNU Pagar Nusa</p>
                </div>
            </div>
            <a href="{{ route('member.profile.edit') }}" class="hidden sm:inline-flex items-center px-4 py-2 bg-white/10 hover:bg-white/20 text-white text-sm font-medium rounded-lg backdrop-blur-sm transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Profil
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left Column: Photo + Quick Info --}}
    <aside class="space-y-6">
        {{-- Photo Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 flex flex-col items-center">
                @if($member->photo)
                    <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-40 h-56 object-cover rounded-lg shadow-md border-2 border-gray-200">
                @else
                    <div class="w-40 h-56 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <p class="text-xs text-gray-400 mt-3">Pas Foto 3x2</p>
            </div>
        </div>

        {{-- Belt Level Badge --}}
        @if($member->belt_level)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-2">Tingkat Sabuk</p>
            @php
                $beltColors = ['merah' => 'bg-red-500', 'kuning' => 'bg-yellow-400', 'putih' => 'bg-gray-100 border border-gray-300', 'biru' => 'bg-blue-600', 'hijau' => 'bg-green-600', 'coklat' => 'bg-amber-800', 'hitam' => 'bg-gray-900'];
                $beltColor = $beltColors[strtolower($member->belt_level)] ?? 'bg-gray-500';
                $textColor = strtolower($member->belt_level) === 'putih' ? 'text-gray-900' : 'text-white';
            @endphp
            <div class="inline-flex items-center space-x-3 px-5 py-3 rounded-full {{ $beltColor }} {{ $textColor }} shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span class="font-bold text-lg">{{ $member->belt_level }}</span>
            </div>
        </div>
        @endif

        {{-- Certificate Card --}}
        <div class="bg-gradient-to-br from-emerald-800 to-green-900 rounded-xl p-6 text-white shadow-sm">
            <div class="p-2 bg-white/10 rounded-xl inline-flex mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Sertifikat Anggota</h3>
            <p class="text-sm text-emerald-200 mb-4">Download sertifikat keanggotaan resmi.</p>
            <a href="{{ route('member.certificate') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-white text-emerald-900 font-semibold rounded-lg hover:bg-emerald-50 transition-all shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download Sertifikat (PDF)
            </a>
        </div>

        {{-- Quick Links --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-3">Tautan Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('member.profile.edit') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition-colors">
                        <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Edit Profil</span>
                </a>
                <a href="{{ route('exams.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-indigo-50 rounded-lg group-hover:bg-indigo-100 transition-colors">
                        <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-indigo-700">Ujian Online</span>
                </a>
                <a href="{{ route('sertifikat.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-emerald-50 rounded-lg group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-emerald-700">Verifikasi Sertifikat</span>
                </a>
            </div>
        </div>
    </aside>

    {{-- Right Column: Profile Details --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Main Profile Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100 px-6 py-4">
                <h2 class="font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    Data Anggota
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Nama Lengkap --}}
                    <div class="sm:col-span-2 p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Nama Lengkap</p>
                        <p class="font-semibold text-lg text-gray-900">{{ $member->name }}</p>
                    </div>

                    {{-- Nomor Anggota --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Nomor Anggota</p>
                        <p class="font-semibold text-gray-900">{{ $member->member_number ?: '-' }}</p>
                    </div>

                    {{-- Angkatan --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Angkatan</p>
                        @if($member->batch)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-indigo-100 text-indigo-800">
                                {{ $member->batch }}
                            </span>
                        @else
                            <p class="font-semibold text-gray-900">-</p>
                        @endif
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Tanggal Lahir</p>
                        <p class="font-semibold text-gray-900">{{ $member->birth_date ? $member->birth_date->format('d/m/Y') : ($member->birth_place ? $member->birth_place : '-') }}</p>
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Tempat Lahir</p>
                        <p class="font-semibold text-gray-900">{{ $member->birth_place ?: '-' }}</p>
                    </div>

                    {{-- Alamat --}}
                    <div class="sm:col-span-2 p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Alamat</p>
                        <p class="font-semibold text-gray-900">{{ $member->address ?: '-' }}</p>
                    </div>

                    {{-- Email --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Email</p>
                        <p class="font-semibold text-gray-900">{{ $member->email ?: '-' }}</p>
                    </div>

                    {{-- Telepon --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Telepon</p>
                        <p class="font-semibold text-gray-900">{{ $member->phone ?: '-' }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Status</p>
                        @if($member->status === 'active')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                <span class="w-2 h-2 bg-red-500 rounded-full mr-1.5"></span>
                                Tidak Aktif
                            </span>
                        @endif
                    </div>

                    {{-- Tanggal Daftar --}}
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Tanggal Daftar</p>
                        <p class="font-semibold text-gray-900">{{ $member->join_date ? $member->join_date->format('d/m/Y') : '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Exam History --}}
        @if($examAttempts->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-b border-green-100 px-6 py-4">
                <h2 class="font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Riwayat Ujian
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ujian</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Skor</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($examAttempts as $a)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 font-medium text-gray-900">{{ $a->exam->title }}</td>
                            <td class="px-6 py-3 text-gray-500">{{ $a->finished_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-bold {{ ($a->score ?? 0) >= 70 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $a->score }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <a href="{{ route('exams.result', $a) }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                    Detail
                                    <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Stats --}}
        @if($examAttempts->isNotEmpty())
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Total Ujian</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $examAttempts->count() }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Rata-rata Skor</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $examAttempts->avg('score') ? number_format($examAttempts->avg('score'), 1) : '-' }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection