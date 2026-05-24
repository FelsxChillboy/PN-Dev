<!doctype html>
<html lang="id">
<head>
<script>if(localStorage.getItem('darkMode')==='true'){document.documentElement.classList.add('dark')}</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - PAC PAGAR NUSA KEMANG')</title>
    <meta name="theme-color" content="#1e3a5f">
    <link rel="icon" type="image/png" href="{{ asset('LOGO PAGARNUSA-01.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100 transition-colors duration-200" x-data="{ sidebarOpen: true }">
<div class="flex h-screen overflow-hidden">
    {{-- Sidebar Desktop --}}
    <aside class="bg-blue-950 text-white w-64 flex-shrink-0 overflow-y-auto hidden md:block transition-all duration-300"
           :class="sidebarOpen ? 'w-64' : 'w-16'">
        <div class="p-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-lg" :class="sidebarOpen ? 'block' : 'hidden'">Admin Panel</h2>
                <button @click="sidebarOpen = !sidebarOpen" class="text-blue-300 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
            </div>
            <nav class="space-y-1">
                <x-admin-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="chart-bar">Dashboard</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.posts.index') }}" :active="request()->routeIs('admin.posts.*')" icon="newspaper">Berita</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.members.index') }}" :active="request()->routeIs('admin.members.*')" icon="users">Anggota</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.management.index') }}" :active="request()->routeIs('admin.management.*')" icon="user-group">Pengurus</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.categories.index') }}" :active="request()->routeIs('admin.categories.*')" icon="tag">Kategori</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.galleries.index') }}" :active="request()->routeIs('admin.galleries.*')" icon="image">Galeri</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.visuals.index') }}" :active="request()->routeIs('admin.visuals.*')" icon="eye">Visual</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.evaluations.index') }}" :active="request()->routeIs('admin.evaluations.*')" icon="star">Evaluasi</x-admin-nav-link>

                <div class="pt-4 pb-2">
                    <p class="text-xs text-blue-400 uppercase tracking-wider font-semibold px-3" :class="sidebarOpen ? 'block' : 'hidden'">Akademik</p>
                </div>
                <x-admin-nav-link href="{{ route('admin.questions.index') }}" :active="request()->routeIs('admin.questions.*')" icon="question-mark-circle">Bank Soal</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.exams.index') }}" :active="request()->routeIs('admin.exams.*')" icon="academic-cap">Ujian</x-admin-nav-link>

                <div class="pt-4 pb-2">
                    <p class="text-xs text-blue-400 uppercase tracking-wider font-semibold px-3" :class="sidebarOpen ? 'block' : 'hidden'">Sistem</p>
                </div>
                <x-admin-nav-link href="{{ route('admin.admins.index') }}" :active="request()->routeIs('admin.admins.*')" icon="cog">Kelola Admin</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')" icon="users">User</x-admin-nav-link>
                <x-admin-nav-link href="{{ route('admin.reimport.index') }}" :active="request()->routeIs('admin.reimport.*')" icon="upload">Import Excel</x-admin-nav-link>

                <hr class="border-blue-800 my-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 px-3 py-2 text-sm text-blue-300 hover:text-white hover:bg-blue-800 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span :class="sidebarOpen ? 'block' : 'hidden'">Website</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center space-x-2 w-full px-3 py-2 text-sm text-red-300 hover:text-red-200 hover:bg-red-900/30 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span :class="sidebarOpen ? 'block' : 'hidden'">Logout</span>
                    </button>
                </form>
            </nav>
        </div>
    </aside>

    {{-- Mobile Sidebar --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 md:hidden">
        <div class="absolute inset-0 bg-black/50" @click="sidebarOpen = false"></div>
        <aside class="absolute left-0 top-0 bottom-0 w-64 bg-blue-950 text-white overflow-y-auto z-50">
            <div class="p-4">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-bold text-lg">Admin Panel</h2>
                    <button @click="sidebarOpen = false" class="text-blue-300 hover:text-white">&times;</button>
                </div>
                <nav class="space-y-1">
                    <x-admin-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="chart-bar">Dashboard</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.posts.index') }}" :active="request()->routeIs('admin.posts.*')" icon="newspaper">Berita</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.members.index') }}" :active="request()->routeIs('admin.members.*')" icon="users">Anggota</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.management.index') }}" :active="request()->routeIs('admin.management.*')" icon="user-group">Pengurus</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.categories.index') }}" :active="request()->routeIs('admin.categories.*')" icon="tag">Kategori</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.galleries.index') }}" :active="request()->routeIs('admin.galleries.*')" icon="image">Galeri</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.visuals.index') }}" :active="request()->routeIs('admin.visuals.*')" icon="eye">Visual</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.evaluations.index') }}" :active="request()->routeIs('admin.evaluations.*')" icon="star">Evaluasi</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.questions.index') }}" :active="request()->routeIs('admin.questions.*')" icon="question-mark-circle">Bank Soal</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.exams.index') }}" :active="request()->routeIs('admin.exams.*')" icon="academic-cap">Ujian</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.admins.index') }}" :active="request()->routeIs('admin.admins.*')" icon="cog">Kelola Admin</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')" icon="users">User</x-admin-nav-link>
                    <x-admin-nav-link href="{{ route('admin.reimport.index') }}" :active="request()->routeIs('admin.reimport.*')" icon="upload">Import Excel</x-admin-nav-link>
                    <hr class="border-blue-800 my-4">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 px-3 py-2 text-sm text-blue-300 hover:text-white hover:bg-blue-800 rounded-lg">← Website</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 w-full px-3 py-2 text-sm text-red-300 hover:text-red-200 hover:bg-red-900/30 rounded-lg">Logout</button>
                    </form>
                </nav>
            </div>
        </aside>
    </div>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3 flex items-center justify-between dark:bg-gray-900 dark:border-gray-800 transition-colors duration-200">
            <div class="flex items-center space-x-3">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-1.5 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-200">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors" title="Toggle dark mode">
                    <svg id="dark-icon-moon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg id="dark-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-blue-700 dark:text-gray-400 dark:hover:text-blue-400 transition-colors">← Website</a>
                <span class="text-sm text-gray-400 dark:text-gray-500">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-gray-50 dark:bg-gray-950 transition-colors duration-200">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg mb-6 flex items-center justify-between shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-600 hover:text-green-800">&times;</button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
@livewireScripts
<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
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
    const moon = document.getElementById('dark-icon-moon');
    const sun = document.getElementById('dark-icon-sun');
    if (moon && sun) {
        moon.classList.toggle('hidden', isDark);
        sun.classList.toggle('hidden', !isDark);
    }
})();
</script>
</body>
</html>
