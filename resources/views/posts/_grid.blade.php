<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($posts as $post)
        <article class="group bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-blue-100 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="relative h-48 bg-gradient-to-br from-blue-100 to-indigo-100 overflow-hidden">
                @if($post->image)
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                @endif
                @if($post->category)
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-blue-900 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                        {{ $post->category->name }}
                    </span>
                @endif
                <span class="absolute bottom-3 right-3 bg-black/40 backdrop-blur-sm text-white text-xs px-2.5 py-1 rounded-full">
                    {{ $post->published_at?->format('d M Y') }}
                </span>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <a href="{{ route('posts.show', $post) }}" class="text-lg font-semibold text-gray-900 group-hover:text-blue-700 transition-colors line-clamp-2">
                    {{ $post->title }}
                </a>
                <p class="text-sm text-gray-500 mt-2 leading-relaxed line-clamp-3 flex-1">
                    {{ $post->excerpt }}
                </p>
                <div class="mt-4 pt-3 border-t border-gray-50">
                    <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center text-sm font-medium text-blue-700 group-hover:text-blue-800 transition-colors">
                        Baca Selengkapnya
                        <svg class="w-3.5 h-3.5 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="md:col-span-2 lg:col-span-3">
            <div class="bg-white rounded-xl p-12 text-center border border-gray-100 shadow-sm">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <h3 class="text-lg font-semibold text-gray-400 mb-1">Belum Ada Berita</h3>
                <p class="text-gray-400">Tidak ada berita yang ditemukan dengan kriteria tersebut.</p>
            </div>
        </div>
    @endforelse
</div>

@if(method_exists($posts, 'links'))
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@endif
