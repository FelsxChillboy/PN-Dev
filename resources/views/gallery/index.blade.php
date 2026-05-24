@extends('layouts.app')

@section('title', 'Galeri - PAC PAGAR NUSA KEMANG')
@section('description', 'Galeri foto kegiatan PAC PAGAR NUSA KEMANG')

@section('content')
{{-- Hero Section --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white mb-8">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-yellow-400 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 px-8 py-12 md:py-16 md:px-12 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Galeri</h1>
        <p class="text-blue-200 max-w-2xl mx-auto">Dokumentasi foto kegiatan dan momen berharga PAC PAGAR NUSA KEMANG</p>
    </div>
</div>

{{-- Gallery Grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"
     x-data="galleryLightbox()"
     x-init="init()"
     @keydown.escape.window="close()"
     @keydown.left.window="prev()"
     @keydown.right.window="next()">
    @foreach($galleries as $index => $item)
    <div class="group relative bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 cursor-pointer"
         @click="open({{ $index }})">
        <div class="aspect-[4/3] overflow-hidden">
            <img src="{{ $item->image_url }}"
                 alt="{{ $item->title }}"
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                 loading="lazy"
                 onerror="this.parentElement.parentElement.style.display='none'">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div class="absolute bottom-0 left-0 right-0 p-4">
                <h3 class="text-white font-semibold text-sm truncate">{{ $item->title }}</h3>
                @if($item->description)
                    <p class="text-white/80 text-xs mt-0.5 truncate">{{ Str::limit($item->description, 60) }}</p>
                @endif
            </div>
        </div>
        {{-- Category Badge --}}
        @if($item->category)
            <div class="absolute top-2 left-2">
                <span class="bg-white/90 backdrop-blur-sm text-gray-700 text-xs font-medium px-2 py-0.5 rounded-full shadow-sm">{{ $item->category }}</span>
            </div>
        @endif
        {{-- Image count indicator --}}
        <div class="absolute top-2 right-2 bg-black/40 backdrop-blur-sm text-white text-xs px-2 py-0.5 rounded-full">
            <svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-8">
    {{ $galleries->links() }}
</div>

{{-- Alpine.js Lightbox --}}
<template x-teleport="body">
    <div x-show="isOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] bg-black/90 backdrop-blur-sm flex items-center justify-center"
         @click.self="close()">

        {{-- Close Button --}}
        <button @click="close()" class="absolute top-4 right-4 text-white/70 hover:text-white transition-colors z-10">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Counter --}}
        <div class="absolute top-4 left-4 text-white/70 text-sm z-10">
            <span x-text="currentIndex + 1"></span> / <span x-text="images.length"></span>
        </div>

        {{-- Prev Button --}}
        <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white transition-colors z-10">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>

        {{-- Next Button --}}
        <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white transition-colors z-10">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Image Container --}}
        <div class="max-w-[90vw] max-h-[85vh] relative">
            <template x-for="(image, i) in images" :key="i">
                <div x-show="i === currentIndex"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">
                    <img :src="image.url"
                         :alt="image.title"
                         class="max-w-full max-h-[75vh] mx-auto rounded-xl shadow-2xl">
                    <div class="text-center mt-4">
                        <p class="text-white font-semibold text-lg" x-text="image.title"></p>
                        <p class="text-white/60 text-sm mt-1" x-show="image.description" x-text="image.description"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script>
function galleryLightbox() {
    return {
        isOpen: false,
        currentIndex: 0,
        images: [],
        init() {
            this.images = [
                @foreach($galleries as $item)
                {
                    url: @json($item->image_url),
                    title: @json($item->title),
                    description: @json($item->description ?? ''),
                },
                @endforeach
            ];
        },
        open(index) {
            this.currentIndex = index;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.isOpen = false;
            document.body.style.overflow = '';
        },
        prev() {
            if (!this.isOpen) return;
            this.currentIndex = this.currentIndex > 0 ? this.currentIndex - 1 : this.images.length - 1;
        },
        next() {
            if (!this.isOpen) return;
            this.currentIndex = this.currentIndex < this.images.length - 1 ? this.currentIndex + 1 : 0;
        },
    }
}
</script>
@endsection
