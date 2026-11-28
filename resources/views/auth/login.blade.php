<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#059669">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>WarungCS — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        @keyframes softFade {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .soft-fade {
            animation: softFade 0.2s ease-out;
        }
    </style>
</head>
<body class="min-h-screen bg-white text-slate-900 overflow-x-hidden">

    {{-- Splash Logo Loading 3 Detik Saat Masuk Halaman Login --}}
    <div id="splash-loader" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950 text-white transition-opacity duration-500">
        <div class="flex flex-col items-center gap-4 px-6 text-center">
            <div class="relative flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-600 shadow-2xl shadow-emerald-600/30">
                <span class="text-4xl font-extrabold tracking-tight text-white">W</span>
                <span class="absolute -inset-1.5 rounded-[28px] border-2 border-emerald-400/40 animate-ping"></span>
            </div>

            <div>
                <div class="text-2xl font-extrabold tracking-tight">
                    Warung<span class="text-emerald-400">CS</span>
                </div>
                <p class="text-xs text-slate-300 mt-1">Memuat halaman login...</p>
            </div>

            <div class="h-8 w-8 rounded-full border-4 border-emerald-500/25 border-t-emerald-400 animate-spin"></div>
        </div>
    </div>

    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-2">

        {{-- KOLOM KIRI: Form Login, Lupa Password & Register --}}
        <div class="bg-white flex flex-col justify-between px-5 py-6 sm:px-10 lg:px-16 xl:px-20">
            {{-- Header Brand --}}
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 group shrink-0">
                    <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white font-extrabold flex items-center justify-center shadow-sm group-hover:bg-emerald-700 transition">
                        W
                    </span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">
                        Warung<span class="text-emerald-600">CS</span>
                    </span>
                </a>
                <span class="text-xs font-medium text-slate-400 text-right">Sistem Kasir &amp; Stok</span>
            </div>

            {{-- Konten Tengah --}}
            <div class="w-full max-w-md mx-auto my-7 lg:my-8">

                @auth
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Akun Aktif</p>
                            <p class="text-sm font-semibold text-slate-900 truncate">
                                {{ auth()->user()->name }} <span class="text-slate-500 font-normal">({{ auth()->user()->username }})</span>
                            </p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-white transition cursor-pointer">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth

                @if (session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- 1. VIEW LOGIN --}}
                <div id="view-login" class="soft-fade">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Selamat datang</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Silakan masukkan username dan password kamu.</p>

                    <form id="login-form" action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <label for="username" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1.5">
                                Username
                            </label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1.5">
                                Password
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <div class="flex items-center justify-between gap-2 text-xs sm:text-sm pt-0.5">
                            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Ingat saya</span>
                            </label>
                            <button
                                type="button"
                                onclick="showAuthView('forgot')"
                                class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
                            >
                                Lupa password?
                            </button>
                        </div>

                        {{-- Tombol Login dengan Loading Kecil di Dalamnya --}}
                        <button
                            type="submit"
                            id="login-submit-btn"
                            class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] disabled:opacity-80 disabled:cursor-not-allowed text-white font-semibold py-3 text-sm shadow-sm transition cursor-pointer inline-flex items-center justify-center gap-2"
                        >
                            <span
                                id="login-spinner"
                                class="hidden h-4 w-4 rounded-full border-2 border-white/35 border-t-white animate-spin"
                            ></span>
                            <span id="login-btn-text">Login</span>
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs sm:text-sm text-slate-500">
                        Belum punya akun?
                        <button
                            type="button"
                            onclick="showAuthView('register')"
                            class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
                        >
                            Register disini
                        </button>
                    </p>
                </div>

                {{-- 2. VIEW REGISTER --}}
                <div id="view-register" class="hidden soft-fade">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Buat akun baru</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Daftar akun untuk mulai menggunakan WarungCS.</p>

                    <form action="{{ route('register.post') }}" method="POST" class="mt-5 space-y-3.5">
                        @csrf

                        <div>
                            <label for="reg_name" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                id="reg_name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="reg_username" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                    Username
                                </label>
                                <input
                                    type="text"
                                    id="reg_username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Pilih username"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                                >
                            </div>

                            <div>
                                <label for="reg_email" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                    Email <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input
                                    type="email"
                                    id="reg_email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="reg_password" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                    Password
                                </label>
                                <input
                                    type="password"
                                    id="reg_password"
                                    name="password"
                                    placeholder="Min. 6 karakter"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                                >
                            </div>

                            <div>
                                <label for="reg_password_confirmation" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                    Konfirmasi Password
                                </label>
                                <input
                                    type="password"
                                    id="reg_password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                                >
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full mt-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 text-sm shadow-sm transition cursor-pointer"
                        >
                            Register
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs sm:text-sm text-slate-500">
                        Sudah punya akun?
                        <button
                            type="button"
                            onclick="showAuthView('login')"
                            class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
                        >
                            Login
                        </button>
                    </p>
                </div>

                {{-- 3. VIEW LUPA PASSWORD --}}
                <div id="view-forgot" class="hidden soft-fade">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Lupa password</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Masukkan username terdaftar lalu atur password baru.</p>

                    <form action="{{ route('password.reset') }}" method="POST" class="mt-5 space-y-3.5">
                        @csrf

                        <div>
                            <label for="forgot_username" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                Username
                            </label>
                            <input
                                type="text"
                                id="forgot_username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username terdaftar"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <div>
                            <label for="forgot_password" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                Password Baru
                            </label>
                            <input
                                type="password"
                                id="forgot_password"
                                name="password"
                                placeholder="Minimal 6 karakter"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <div>
                            <label for="forgot_password_confirmation" class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                id="forgot_password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base sm:text-sm focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/15"
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 text-sm transition cursor-pointer"
                        >
                            Reset Password
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs sm:text-sm text-slate-500">
                        Kembali ke halaman
                        <button
                            type="button"
                            onclick="showAuthView('login')"
                            class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
                        >
                            Login
                        </button>
                    </p>
                </div>

            </div>

            {{-- Footer Pembuat --}}
            <div class="text-xs text-slate-400 flex items-center justify-between gap-2 pt-2 border-t border-slate-100 lg:border-0 lg:pt-0">
                <span>Dibuat oleh <strong class="text-slate-600 font-semibold">Christian Sipayung</strong></span>
                <span>WarungCS</span>
            </div>
        </div>

        {{-- KOLOM KANAN: Gambar Minimarket / Warung --}}
        <div class="relative h-56 sm:h-72 lg:h-auto lg:min-h-screen bg-slate-900 overflow-hidden flex items-end p-5 sm:p-8 lg:p-12 text-white">
            @if (file_exists(public_path('images/warungcs.jpg')))
                <img
                    src="{{ asset('images/warungcs.jpg') }}"
                    alt="WarungCS Minimarket"
                    class="absolute inset-0 w-full h-full object-cover"
                >
            @elseif (file_exists(public_path('images/warungcs.png')))
                <img
                    src="{{ asset('images/warungcs.png') }}"
                    alt="WarungCS Minimarket"
                    class="absolute inset-0 w-full h-full object-cover"
                >
            @else
                <img
                    src="https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&w=1400&q=80"
                    alt="Minimarket Modern WarungCS"
                    class="absolute inset-0 w-full h-full object-cover"
                >
            @endif

            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-emerald-950/20"></div>

            <div class="relative z-10 max-w-lg">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/25 border border-emerald-300/40 text-emerald-200 text-[11px] sm:text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    WARUNG &amp; MINIMARKET
                </span>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold mt-2.5 leading-snug">
                    Kelola stok &amp; transaksi warung lebih cepat dan rapi.
                </h2>
                <p class="hidden sm:block text-sm text-slate-200/90 mt-2">
                    Pantau barang dagangan, update harga, dan catat penjualan harian dalam satu aplikasi WarungCS.
                </p>
            </div>
        </div>

    </div>

    <script>
        function showAuthView(view) {
            ['login', 'register', 'forgot'].forEach((name) => {
                const el = document.getElementById('view-' + name);
                if (name === view) {
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            });
        }

        // Splash logo loading 3 detik saat membuka halaman login
        window.addEventListener('DOMContentLoaded', () => {
            const splash = document.getElementById('splash-loader');
            if (splash) {
                setTimeout(() => {
                    splash.classList.add('opacity-0', 'pointer-events-none');
                    setTimeout(() => {
                        splash.remove();
                    }, 500);
                }, 3000);
            }

            // Loading kecil di tombol Login saat form dikirim
            const loginForm = document.getElementById('login-form');
            const loginBtn = document.getElementById('login-submit-btn');
            const loginSpinner = document.getElementById('login-spinner');
            const loginBtnText = document.getElementById('login-btn-text');

            if (loginForm && loginBtn && loginSpinner && loginBtnText) {
                loginForm.addEventListener('submit', () => {
                    if (!loginForm.checkValidity()) return;
                    loginBtn.disabled = true;
                    loginSpinner.classList.remove('hidden');
                    loginBtnText.textContent = 'Memproses...';
                });
            }
        });

        // Reset status tombol jika user kembali ke halaman lewat tombol Back browser
        window.addEventListener('pageshow', () => {
            const loginBtn = document.getElementById('login-submit-btn');
            const loginSpinner = document.getElementById('login-spinner');
            const loginBtnText = document.getElementById('login-btn-text');
            if (loginBtn && loginSpinner && loginBtnText) {
                loginBtn.disabled = false;
                loginSpinner.classList.add('hidden');
                loginBtnText.textContent = 'Login';
            }
        });

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>
</html>