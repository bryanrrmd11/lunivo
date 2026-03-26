<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Lunivo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-lunivo-dark font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-lunivo-green to-lunivo-blue flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-white font-semibold text-2xl tracking-tight">Lunivo</span>
            </div>
            <p class="text-gray-500 text-sm">Illuminate your brand's universe.</p>
        </div>

        {{-- Card --}}
        <div class="card-lunivo p-8">
            <h2 class="text-white font-semibold text-xl mb-1">Selamat datang kembali</h2>
            <p class="text-gray-500 text-sm mb-6">Masuk ke akun Lunivo kamu</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="kamu@email.com"
                           class="input-lunivo @error('email') border-red-500 @enderror"
                           required autofocus>
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-medium text-gray-400">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs text-lunivo-green hover:text-lunivo-green/80 transition-colors">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input type="password"
                           name="password"
                           placeholder="••••••••"
                           class="input-lunivo @error('password') border-red-500 @enderror"
                           required>
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-lunivo-dark-3 bg-lunivo-dark-3 text-lunivo-green focus:ring-lunivo-green focus:ring-offset-0">
                    <label for="remember" class="text-sm text-gray-400">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-primary w-full justify-center flex items-center gap-2 mt-2">
                    Masuk ke Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </form>
        </div>

        {{-- Register link --}}
        <p class="text-center text-gray-500 text-sm mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-lunivo-green hover:text-lunivo-green/80 transition-colors font-medium">
                Daftar gratis
            </a>
        </p>

        {{-- Demo credentials --}}
        <div class="mt-4 p-4 bg-lunivo-dark-2 border border-lunivo-dark-3 rounded-xl">
            <p class="text-xs text-gray-500 text-center mb-2 font-medium">Demo credentials</p>
            <p class="text-xs text-gray-400 text-center">📧 admin@lunivo.com</p>
            <p class="text-xs text-gray-400 text-center">🔑 password</p>
        </div>
    </div>

</body>
</html>