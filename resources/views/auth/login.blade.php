<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PAC PAGAR NUSA KEMANG</title>
    <meta name="theme-color" content="#1e3a5f">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-blue-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">PAC PAGAR NUSA</h1>
            <p class="text-blue-200 mt-1">KEMANG</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-1">Selamat Datang</h2>
            <p class="text-sm text-gray-500 mb-6">Silakan login ke akun Anda</p>

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded-r-lg mb-4 text-sm">
                    {{ $errors->first('email') ?? 'Terjadi kesalahan' }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        placeholder="Masukkan password">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>
                <button type="submit"
                    class="w-full bg-blue-900 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-800 focus:ring-4 focus:ring-blue-200 transition-all">
                    Login
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-700 font-medium hover:text-blue-800 transition-colors">Daftar</a>
            </p>
        </div>

        {{-- Back to Home --}}
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-blue-200 text-sm hover:text-white transition-colors">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
