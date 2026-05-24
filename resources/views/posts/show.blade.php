@extends('layouts.app')

@section('title', $post->title . ' - PAC PAGAR NUSA KEMANG')
@section('description', $post->excerpt)
@section('og_title', $post->title)
@section('og_description', $post->excerpt)

@section('content')
{{-- Hero Section with Image --}}
<div class="relative overflow-hidden rounded-2xl mb-8 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900">
    @if($post->image)
        <div class="absolute inset-0">
            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover opacity-30">
        </div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-blue-900/40 to-transparent"></div>
    <div class="relative z-10 px-6 sm:px-8 py-16 md:py-20">
        @if($post->category)
            <span class="inline-block bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1 rounded-full mb-4">
                {{ $post->category->name }}
            </span>
        @endif
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white leading-tight mb-3">{{ $post->title }}</h1>
        <div class="flex flex-wrap items-center gap-3 text-sm text-blue-200">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ $post->published_at?->format('d F Y') }}
            </span>
            @if($post->author)
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ $post->author->name }}
                </span>
            @endif
        </div>
    </div>
</div>

{{-- Content --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Main Article --}}
    <article class="lg:col-span-2">
        <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm border border-gray-100">
            @if($post->excerpt)
                <p class="text-lg text-gray-600 leading-relaxed mb-6 font-medium border-l-4 border-blue-200 pl-4 italic">
                    {{ $post->excerpt }}
                </p>
            @endif

            <div class="prose prose-gray max-w-none prose-headings:font-bold prose-headings:text-gray-900 prose-a:text-blue-700 prose-a:no-underline hover:prose-a:underline prose-img:rounded-xl prose-img:shadow-md">
                {!! nl2br(e($post->body)) !!}
            </div>

            {{-- Share & Navigation --}}
            <div class="mt-8 pt-6 border-t border-gray-100">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-700 transition-colors group">
                        <svg class="w-4 h-4 mr-1.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Berita
                    </a>
                    <div class="flex items-center space-x-2">
                        <span class="text-xs text-gray-400">Bagikan:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="p-2 bg-sky-50 text-sky-600 rounded-lg hover:bg-sky-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" target="_blank" rel="noopener" class="p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    {{-- Sidebar --}}
    <aside class="space-y-6">
        {{-- Categories --}}
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-900 mb-4">Kategori</h3>
            <div class="space-y-2">
                @foreach($categories as $cat)
                    <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="flex items-center justify-between p-2.5 rounded-lg hover:bg-gray-50 transition-colors group">
                        <span class="text-sm text-gray-600 group-hover:text-blue-700 transition-colors">{{ $cat->name }}</span>
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full group-hover:bg-blue-50 group-hover:text-blue-700 transition-colors">{{ $cat->posts_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Related Posts --}}
        @if($relatedPosts->count() > 0)
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-gray-900 mb-4">Berita Terkait</h3>
                <div class="space-y-4">
                    @foreach($relatedPosts as $related)
                        <a href="{{ route('posts.show', $related) }}" class="flex items-start space-x-3 group">
                            <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-blue-100 to-indigo-100 flex-shrink-0 overflow-hidden">
                                @if($related->image)
                                    <img src="{{ $related->image }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 group-hover:text-blue-700 transition-colors line-clamp-2">{{ $related->title }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $related->published_at?->format('d M Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </aside>
</div>
@endsection
