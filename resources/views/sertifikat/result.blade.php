@extends('layouts.app')

@section('title', 'Hasil Verifikasi - PAC PAGAR NUSA KEMANG')

@section('content')
{{-- Hero --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-800 via-green-800 to-teal-900 text-white mb-10">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-teal-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-12 md:px-12 text-center">
        <div class="inline-flex p-4 bg-white/10 rounded-full backdrop-blur-sm mb-4">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Sertifikat Terverifikasi</h1>
        <p class="text-lg text-emerald-200">Data berikut tercatat di sistem PAC PAGAR NUSA KEMANG</p>
    </div>
</div>

{{-- Certificate Card --}}
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Certificate header --}}
        <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border-b border-yellow-100 px-6 sm:px-8 py-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-3">
                <svg class="w-8 h-8 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900">SERTIFIKAT KEANGGOTAAN</h2>
            <p class="text-sm text-gray-500 mt-1">PAC PAGAR NUSA KEMANG</p>
        </div>

        {{-- Member data --}}
        <div class="px-6 sm:px-8 py-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Nama Lengkap</p>
                    <p class="font-semibold text-gray-900">{{ $member->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Nomor Anggota</p>
                    <p class="font-semibold text-gray-900">{{ $member->member_number }}</p>
                </div>
                @if($member->nik && $member->nik !== $member->email)
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">NIK</p>
                    <p class="font-semibold text-gray-900">{{ $member->nik }}</p>
                </div>
                @endif
                @if($member->birth_place)
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Tempat Lahir</p>
                    <p class="font-semibold text-gray-900">{{ $member->birth_place }}</p>
                </div>
                @endif
                @if($member->position)
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Ujian / Angkatan</p>
                    <p class="font-semibold text-gray-900">{{ $member->position }}</p>
                </div>
                @endif
                <div>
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
            </div>

            {{-- Verification badge --}}
            <div class="mt-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-emerald-100 rounded-lg flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-emerald-900 text-sm">Status: Terverifikasi</p>
                        <p class="text-xs text-emerald-700 mt-0.5">Sertifikat ini telah diverifikasi dan terdaftar di sistem PAC PAGAR NUSA KEMANG.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('sertifikat.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Verifikasi Sertifikat Lain
        </a>
    </div>
</div>
@endsection
