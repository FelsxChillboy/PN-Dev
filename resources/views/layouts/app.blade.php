<!doctype html>
<html lang="id">
<head>
<script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark')}</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PAC PAGAR NUSA KEMANG')</title>
    <meta name="description" content="@yield('description', 'PAC PAGAR NUSA KEMANG - Pencak Silat Pagar Nusa Cabang Kemang')">
    <meta property="og:title" content="@yield('og_title', 'PAC PAGAR NUSA KEMANG')">
    <meta property="og:description" content="@yield('og_description', 'PAC PAGAR NUSA KEMANG - Pencak Silat Pagar Nusa Cabang Kemang')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="theme-color" content="#1e3a5f">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" href="{{ asset('LOGO PAGARNUSA-01.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100 transition-colors duration-200">
{{-- Navigation --}}
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 dark:bg-gray-900 dark:border-gray-800 transition-colors duration-200" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('logopach.png') }}" alt="PAC PAGAR NUSA KEMANG" class="h-20 w-auto">
                </a>
            </div>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center space-x-1">
                <x-nav-link href="{{ route('posts.index') }}" :active="request()->routeIs('posts.*')">Berita</x-nav-link>
                <x-nav-link href="{{ route('gallery.index') }}" :active="request()->routeIs('gallery.*')">Galeri</x-nav-link>
                <x-nav-link href="{{ route('profil') }}" :active="request()->routeIs('profil')">Profil</x-nav-link>
                <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">Kontak</x-nav-link>
                <x-nav-link href="{{ route('sertifikat.index') }}" :active="request()->routeIs('sertifikat.*')">Sertifikat</x-nav-link>
                @auth
                    <x-nav-link href="{{ route('exams.index') }}" :active="request()->routeIs('exams.*')">Ujian</x-nav-link>
                @endauth
            </div>

            {{-- Auth Buttons + Mobile Toggle --}}
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('member.profile') }}" class="hidden md:inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ auth()->user()->name }}
                    </a>
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex items-center px-3 py-1.5 text-sm font-medium bg-blue-900 text-white rounded-lg hover:bg-blue-800 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:inline">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 transition-colors">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden md:inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="hidden md:inline-flex items-center px-4 py-1.5 text-sm font-medium bg-blue-900 text-white rounded-lg hover:bg-blue-800 transition-colors">Daftar</a>
                @endauth

                {{-- Dark Mode Toggle --}}
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors" title="Toggle dark mode">
                    <svg id="dark-icon-moon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg id="dark-icon-sun" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': mobileOpen, 'inline-flex': !mobileOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'inline-flex': mobileOpen, 'hidden': !mobileOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-cloak class="md:hidden pb-4 space-y-1">
            <x-mobile-nav-link href="{{ route('posts.index') }}" :active="request()->routeIs('posts.*')">Berita</x-mobile-nav-link>
            <x-mobile-nav-link href="{{ route('gallery.index') }}" :active="request()->routeIs('gallery.*')">Galeri</x-mobile-nav-link>
            <x-mobile-nav-link href="{{ route('profil') }}" :active="request()->routeIs('profil')">Profil</x-mobile-nav-link>
            <x-mobile-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">Kontak</x-mobile-nav-link>
            <x-mobile-nav-link href="{{ route('sertifikat.index') }}" :active="request()->routeIs('sertifikat.*')">Sertifikat</x-mobile-nav-link>
            @auth
                <x-mobile-nav-link href="{{ route('exams.index') }}" :active="request()->routeIs('exams.*')">Ujian</x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('member.profile') }}" :active="request()->routeIs('member.*')">Profil Saya</x-mobile-nav-link>
                @if(auth()->user()->hasRole('admin'))
                    <x-mobile-nav-link href="{{ route('admin.dashboard') }}">Admin Panel</x-mobile-nav-link>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors">Logout</button>
                </form>
            @else
                <x-mobile-nav-link href="{{ route('login') }}">Login</x-mobile-nav-link>
                <x-mobile-nav-link href="{{ route('register') }}">Daftar</x-mobile-nav-link>
            @endauth
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg mb-6 flex items-center justify-between shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-green-600 hover:text-green-800">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-lg mb-6 shadow-sm">
            <div class="flex items-center space-x-2 mb-1">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-semibold">Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside ml-6 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

{{-- Footer --}}
<footer class="bg-blue-950 text-blue-200 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white font-bold text-lg mb-3">PAC PAGAR NUSA KEMANG</h3>
                <p class="text-sm leading-relaxed">Pencak Silat Pagar Nusa Cabang Kemang. Berdedikasi mengembangkan seni bela diri pencak silat dan membentuk generasi muda berkarakter.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('posts.index') }}" class="hover:text-white transition-colors">Berita & Kegiatan</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="hover:text-white transition-colors">Galeri</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-white transition-colors">Profil Organisasi</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Layanan</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('exams.index') }}" class="hover:text-white transition-colors">Ujian Online</a></li>
                    <li><a href="{{ route('sertifikat.index') }}" class="hover:text-white transition-colors">Verifikasi Sertifikat</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Pendaftaran Anggota</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-blue-800 mt-8 pt-6 text-center text-sm">
            &copy; {{ date('Y') }} PAC PAGAR NUSA KEMANG. All rights reserved.
        </div>
    </div>
</footer>

@livewireScripts
<script src="//unpkg.com/alpinejs" defer></script>
<script>
function toggleDarkMode() {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');
    localStorage.setItem('darkMode', isDark);
    document.getElementById('dark-icon-moon').classList.toggle('hidden', isDark);
    document.getElementById('dark-icon-sun').classList.toggle('hidden', !isDark);
}
(function() {
    const isDark = localStorage.getItem('darkMode') === 'true';
    document.getElementById('dark-icon-moon').classList.toggle('hidden', isDark);
    document.getElementById('dark-icon-sun').classList.toggle('hidden', !isDark);
})();
</script>
</body>
</html>
