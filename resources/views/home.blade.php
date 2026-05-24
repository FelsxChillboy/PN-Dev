@extends('layouts.app')

@section('title', 'Beranda - PAC PAGAR NUSA KEMANG')

@section('content')
{{-- Hero Section --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white mb-12">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-16 md:py-24 md:px-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">
            {{ $visuals['herojudul'] ?? 'PAC PAGAR NUSA KEMANG' }}
        </h1>
        <p class="text-lg md:text-xl text-blue-200 mb-8 max-w-2xl mx-auto">
            {{ $visuals['herosub'] ?? 'Membentuk Generasi Berkarakter, Disiplin, dan Berakhlak Mulia melalui Seni Bela Diri Pencak Silat' }}
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}"
               class="inline-flex items-center px-6 py-3 bg-yellow-400 text-yellow-900 font-bold rounded-xl hover:bg-yellow-300 transition-all shadow-lg shadow-yellow-500/25">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Daftar Anggota
            </a>
            <a href="{{ route('profil') }}"
               class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-white/20 transition-all border border-white/20">
                Pelajari Lebih Lanjut
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</div>

{{-- Marquee --}}
@if(!empty($visuals['marquee']))
<div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-xl mb-8 flex items-center space-x-3 shadow-sm">
    <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    <span class="font-medium">{{ $visuals['marquee'] }}</span>
</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
    <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-blue-900">{{ $memberCount }}</div>
        <div class="text-sm text-gray-500 mt-1">Anggota Terdaftar</div>
    </div>
    <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-green-700">{{ $latestPosts->count() }}+</div>
        <div class="text-sm text-gray-500 mt-1">Berita Terbaru</div>
    </div>
    <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-purple-700">{{ \App\Models\Exam::count() }}</div>
        <div class="text-sm text-gray-500 mt-1">Ujian Tersedia</div>
    </div>
    <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="text-3xl font-bold text-amber-700">{{ \App\Models\Gallery::count() }}</div>
        <div class="text-sm text-gray-500 mt-1">Foto Galeri</div>
    </div>
</div>

{{-- Main Content --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Latest News --}}
    <div class="lg:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Berita Terbaru</h2>
            <a href="{{ route('posts.index') }}" class="text-sm text-blue-700 hover:text-blue-800 font-medium transition-colors">Lihat Semua →</a>
        </div>

        <div class="space-y-4">
            @forelse($latestPosts as $post)
                <article class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-all group">
                    <div class="flex items-center space-x-2 text-xs text-gray-400 mb-2">
                        @if($post->category)
                            <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full font-medium">{{ $post->category->name }}</span>
                            <span>•</span>
                        @endif
                        <span>{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <a href="{{ route('posts.show', $post) }}" class="text-lg font-semibold text-gray-900 group-hover:text-blue-700 transition-colors">
                        {{ $post->title }}
                    </a>
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">{{ $post->excerpt }}</p>
                    <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center text-sm text-blue-700 font-medium mt-3 group-hover:text-blue-800 transition-colors">
                        Baca selengkapnya
                        <svg class="w-3.5 h-3.5 ml-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </article>
            @empty
                <div class="bg-white rounded-xl p-8 text-center text-gray-400 border border-gray-100">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <p>Belum ada berita tersedia</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-6">
        {{-- Member Count Card --}}
        <div class="bg-gradient-to-br from-blue-900 to-indigo-900 rounded-xl p-6 text-white shadow-lg">
            <div class="flex items-center space-x-3 mb-4">
                <div class="p-2 bg-white/10 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-blue-200 text-sm">Total Anggota</p>
                    <p class="text-3xl font-bold">{{ $memberCount }}</p>
                </div>
            </div>
            <a href="{{ route('register') }}" class="block w-full text-center py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-colors border border-white/20">
                Bergabung Sekarang
            </a>
        </div>

        {{-- Quick Links --}}
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-4">Menu Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('profil') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition-colors">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Profil Organisasi</span>
                </a>
                <a href="{{ route('exams.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-green-50 rounded-lg group-hover:bg-green-100 transition-colors">
                        <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Ujian Online</span>
                </a>
                <a href="{{ route('sertifikat.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-purple-50 rounded-lg group-hover:bg-purple-100 transition-colors">
                        <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-purple-700">Verifikasi Sertifikat</span>
                </a>
                <a href="{{ route('gallery.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-pink-50 rounded-lg group-hover:bg-pink-100 transition-colors">
                        <svg class="w-5 h-5 text-pink-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-pink-700">Galeri Foto</span>
                </a>
            </div>
        </div>
    </aside>
</div>
@endsection
