@extends('layouts.app')

@section('title', 'Profil - PAC PAGAR NUSA KEMANG')
@section('description', 'Profil organisasi PAC PAGAR NUSA KEMANG - Pencak Silat Pagar Nusa')

@section('content')
{{-- Hero Section --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white mb-12">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-16 md:py-20 md:px-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Profil Organisasi</h1>
        <p class="text-lg md:text-xl text-blue-200 max-w-2xl mx-auto">Mengenal lebih dekat PAC PAGAR NUSA KEMANG</p>
    </div>
</div>

{{-- Content --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Main Content --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- About --}}
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <div class="w-1 h-6 bg-blue-900 rounded-full mr-3"></div>
                Tentang Kami
            </h2>
            <div class="prose prose-gray max-w-none">
                <p class="text-gray-700 leading-relaxed">
                    <strong>PAC PAGAR NUSA KEMANG</strong> adalah organisasi pencak silat di bawah naungan PSNU Pagar Nusa yang berkedudukan di Kecamatan Kemang. Organisasi ini bergerak di bidang seni bela diri pencak silat yang merupakan salah satu warisan budaya bangsa Indonesia.
                </p>
                <p class="text-gray-700 leading-relaxed mt-4">
                    Berdedikasi untuk mengembangkan seni bela diri pencak silat dan membentuk generasi muda yang berkarakter, disiplin, dan berakhlak mulia. Melalui latihan rutin dan berbagai kegiatan positif, kami berusaha mencetak kader-kader terbaik yang tidak hanya mahir dalam teknik pencak silat, tetapi juga memiliki mental dan spiritual yang kuat.
                </p>
            </div>
        </div>

        {{-- Vision & Mission --}}
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <div class="w-1 h-6 bg-green-700 rounded-full mr-3"></div>
                Visi & Misi
            </h2>
            <div class="space-y-4">
                <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                    <div class="flex items-start space-x-3">
                        <div class="p-2 bg-green-100 rounded-lg flex-shrink-0">
                            <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-green-900">Visi</h3>
                            <p class="text-sm text-green-800 mt-1 leading-relaxed">Menjadi pusat pengembangan pencak silat yang unggul dalam membentuk generasi muda yang berkarakter, disiplin, dan berakhlak mulia.</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                    <div class="flex items-start space-x-3">
                        <div class="p-2 bg-blue-100 rounded-lg flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-blue-900">Misi</h3>
                            <ul class="text-sm text-blue-800 mt-1 space-y-1 list-disc list-inside">
                                <li>Melestarikan dan mengembangkan seni bela diri pencak silat</li>
                                <li>Membentuk kader yang berkarakter, disiplin, dan berakhlak mulia</li>
                                <li>Menyelenggarakan latihan dan kegiatan yang bermanfaat bagi anggota</li>
                                <li>Menjalin kerjasama dengan berbagai pihak untuk kemajuan organisasi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Structure --}}
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <div class="w-1 h-6 bg-purple-700 rounded-full mr-3"></div>
                Struktur Organisasi
            </h2>

            @if($managements->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($managements as $m)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100 hover:border-purple-200 hover:shadow-sm transition-all">
                            <div class="flex-shrink-0">
                                @if($m->photo)
                                    <img src="{{ $m->photo_url }}" alt="{{ $m->name }}"
                                         class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-full border-2 border-white shadow-sm">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center border-2 border-white shadow-sm">
                                        <span class="text-lg font-bold text-purple-700">
                                            {{ strtoupper(substr($m->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                    {{ $m->position }}
                                </p>
                                <p class="text-sm font-medium text-gray-900 mt-0.5 truncate">
                                    {{ $m->name }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">Informasi struktur organisasi akan segera diperbarui.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-6">
        {{-- Quick Info --}}
        <div class="bg-gradient-to-br from-blue-900 to-indigo-900 rounded-xl p-6 text-white shadow-lg">
            <h3 class="font-semibold text-lg mb-4">Informasi</h3>
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-blue-200">Lokasi</p>
                        <p class="text-sm font-medium">Kecamatan Kemang, Bogor</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-blue-200">Anggota Aktif</p>
                        <p class="text-sm font-medium">{{ \App\Models\Member::where('status', 'active')->count() }} Anggota</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-blue-200">Berdiri</p>
                        <p class="text-sm font-medium">Sejak 2024</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-4">Tautan Terkait</h3>
            <div class="space-y-2">
                <a href="{{ route('posts.index') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition-colors">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Berita & Kegiatan</span>
                </a>
                <a href="{{ route('contact') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors group">
                    <div class="p-2 bg-green-50 rounded-lg group-hover:bg-green-100 transition-colors">
                        <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Hubungi Kami</span>
                </a>
            </div>
        </div>
    </aside>
</div>
@endsection
