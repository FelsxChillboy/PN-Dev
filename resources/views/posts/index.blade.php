@extends('layouts.app')

@section('title', 'Berita & Kegiatan - PAC PAGAR NUSA KEMANG')
@section('description', 'Berita dan kegiatan terbaru PAC PAGAR NUSA KEMANG')

@section('content')
<div x-data="postSearch()">
    {{-- Hero Section --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white mb-8">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
        </div>
        <div class="relative z-10 px-8 py-12 md:py-16 md:px-12 text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-3">Berita & Kegiatan</h1>
            <p class="text-blue-200 max-w-2xl mx-auto">Informasi terbaru seputar kegiatan dan perkembangan PAC PAGAR NUSA KEMANG</p>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white rounded-xl p-4 sm:p-6 shadow-sm border border-gray-100 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span class="font-medium text-gray-700">Filter Berita</span>
                <span x-show="search || category" class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium" x-cloak>Filter Aktif</span>
            </div>
            <button @click="filterOpen = !filterOpen" class="text-sm text-blue-700 hover:text-blue-800 font-medium transition-colors">
                <span x-show="!filterOpen">Tampilkan Filter</span>
                <span x-show="filterOpen">Sembunyikan Filter</span>
            </button>
        </div>

        <div x-show="filterOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 pt-4 border-t border-gray-100">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                    <select x-model="category" @change="doSearch()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Pencarian</label>
                    <div class="relative">
                        <input type="text" x-model="search" @input.debounce.300ms="doSearch()" placeholder="Cari judul atau isi berita..." class="w-full border border-gray-200 rounded-lg pl-9 pr-10 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <div x-show="loading" class="absolute right-3 top-1/2 -translate-y-1/2" x-cloak>
                            <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-3 mt-3">
                <button @click="doSearch()" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Cari
                </button>
                <button x-show="search || category" @click="search = ''; category = ''; doSearch()" class="text-sm text-gray-500 hover:text-gray-700 transition-colors" x-cloak>
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    {{-- Active Filters --}}
    <div x-show="search || category" class="flex items-center space-x-2 mb-6" x-cloak>
        <span class="text-sm text-gray-500">Menampilkan hasil untuk:</span>
        <span x-show="search" class="inline-flex items-center space-x-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span x-text="'&quot;' + search + '&quot;'"></span>
        </span>
        <span x-show="category" class="inline-flex items-center space-x-1 bg-purple-50 text-purple-700 text-xs font-medium px-2.5 py-1 rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <span x-text="category"></span>
        </span>
        <button @click="search = ''; category = ''; doSearch()" class="text-sm text-red-600 hover:text-red-700 ml-2 transition-colors">Reset</button>
    </div>

    {{-- Posts Grid with Loading Overlay --}}
    <div class="relative">
        <div x-show="loading" class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 flex items-center justify-center rounded-xl" x-cloak>
            <div class="flex items-center space-x-2 text-blue-900">
                <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span class="text-sm font-medium">Memuat...</span>
            </div>
        </div>

        <div id="posts-grid">
            @include('posts._grid')
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('postSearch', () => ({
            filterOpen: false,
            search: '{{ request('search') }}',
            category: '{{ request('category') }}',
            loading: false,
            timer: null,
            doSearch() {
                clearTimeout(this.timer);
                this.timer = setTimeout(() => {
                    this.loading = true;
                    const params = new URLSearchParams();
                    if (this.search) params.set('search', this.search);
                    if (this.category) params.set('category', this.category);
                    const url = '{{ route('posts.index') }}' + '?' + params.toString();

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        const gridContainer = document.getElementById('posts-grid');
                        if (gridContainer && data.html) {
                            gridContainer.innerHTML = data.html;
                        }
                        this.loading = false;
                    })
                    .catch(() => {
                        this.loading = false;
                    });
                }, 300);
            }
        }));
    });
</script>
@endsection
