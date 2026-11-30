<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Fotokopi Cahaya Surya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Tailwind CSS CDN (Ganti dengan @vite('resources/css/app.css') jika sudah terpasang di Laravel) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Latar belakang gradasi gelap dengan efek pencahayaan lembut sesuai referensi */
        .bg-cahaya-surya {
            background-color: #0b1324;
            background-image: 
                radial-gradient(circle at 48% 12%, rgba(56, 82, 125, 0.42) 0%, rgba(16, 28, 52, 0.15) 45%, transparent 70%),
                radial-gradient(ellipse at 18% 92%, rgba(8, 14, 28, 0.95) 0%, transparent 60%),
                linear-gradient(135deg, #16233b 0%, #0e172a 55%, #09101f 100%);
        }
    </style>
</head>
<body class="bg-cahaya-surya min-h-screen text-white flex flex-col justify-between relative overflow-x-hidden selection:bg-blue-500 selection:text-white">

    <!-- Efek kurva bayangan halus di kiri bawah -->
    <div class="pointer-events-none fixed -bottom-32 -left-24 w-[520px] h-[360px] rounded-full bg-[#070d19]/80 blur-2xl"></div>

    <!-- Header / Logo Pojok Kiri Atas -->
    <header class="w-full max-w-7xl mx-auto px-6 sm:px-10 pt-7 z-10">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
            <div class="w-8 h-8 rounded-lg bg-[#2b4c7e] border border-blue-400/20 flex items-center justify-center shadow-md group-hover:bg-[#355c96] transition">
                <span class="text-xs font-bold tracking-tight text-white">CS</span>
            </div>
            <span class="text-sm sm:text-base font-semibold tracking-tight text-slate-100">
                Fotokopi Cahaya Surya
            </span>
        </a>
    </header>

    <!-- Konten Utama -->
    <main class="w-full max-w-6xl mx-auto px-6 sm:px-10 py-12 my-auto z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Bagian Kiri: Teks Sambutan -->
            <div class="lg:col-span-6 space-y-4 text-left">
                <p class="text-xs font-semibold tracking-[0.22em] text-slate-300/90 uppercase">
                    SELAMAT DATANG DI
                </p>
                
                <h1 class="text-5xl sm:text-6xl font-bold leading-[1.08] tracking-tight text-[#566d91]">
                    Cahaya<br>
                    Surya
                </h1>
                
                <p class="text-sm sm:text-base text-slate-300/90 font-normal pt-1">
                    Fotokopi &middot; Alat tulis &middot; Cash
                </p>
            </div>

            <div class="lg:col-span-6 flex justify-center lg:justify-end">
                <div class="w-full max-w-[420px] rounded-2xl bg-[#132039]/80 backdrop-blur-md border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.45)] p-8 sm:p-10">
                    
                    <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        Masuk ke akun
                    </h2>

                    <!-- Tab Pilihan Role (Admin / Kasir) -->
                    <div class="flex items-center gap-6 mt-5 mb-6 border-b border-white/5 pb-2">
                        <button 
                            type="button" 
                            id="tab-admin"
                            onclick="selectRole('admin')"
                            class="relative pb-2 text-sm font-semibold text-white transition-colors focus:outline-none">
                            Admin
                            <span id="indicator-admin" class="absolute left-0 -bottom-[9px] w-full h-[2px] bg-white rounded-full transition-all duration-200"></span>
                        </button>

                        <button 
                            type="button" 
                            id="tab-kasir"
                            onclick="selectRole('kasir')"
                            class="relative pb-2 text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                            Kasir
                            <span id="indicator-kasir" class="absolute left-0 -bottom-[9px] w-0 h-[2px] bg-white rounded-full transition-all duration-200"></span>
                        </button>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 rounded-lg bg-red-500/15 border border-red-400/30 px-3.5 py-2.5 text-xs text-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Form Login -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="role" id="role-input" value="admin">

                        <!-- Input Username -->
                        <div>
                            <label for="username" class="block text-xs font-medium text-slate-200 mb-1.5">
                                Username
                            </label>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                value="{{ old('username', 'admin') }}"
                                required
                                autocomplete="username"
                                class="w-full h-11 px-3.5 rounded-lg bg-[#243452]/90 border border-white/5 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 focus:bg-[#2a3d60] transition"
                            >
                        </div>

                        <!-- Input Password -->
                        <div>
                            <label for="password" class="block text-xs font-medium text-slate-200 mb-1.5">
                                Password
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                value="admin123"
                                required
                                autocomplete="current-password"
                                class="w-full h-11 px-3.5 rounded-lg bg-[#243452]/90 border border-white/5 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 focus:bg-[#2a3d60] transition"
                            >
                        </div>

                        <!-- Tombol Submit -->
                        <div class="pt-3">
                            <button 
                                type="submit" 
                                class="w-full h-11 rounded-full bg-gradient-to-r from-[#9cb3d6] via-[#738fb9] to-[#4e6b96] hover:from-[#abc0e0] hover:to-[#5979a8] text-white text-sm font-semibold shadow-lg shadow-blue-950/50 transition duration-200 active:scale-[0.99] cursor-pointer">
                                Masuk
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </main>

    <!-- Spacer Bawah agar posisi vertikal tetap seimbang -->
    <div class="h-6"></div>

    <!-- Script Interaktif untuk Tab & Auto-Fill Akun Demo -->
    <script>
        function selectRole(role) {
            const tabAdmin = document.getElementById('tab-admin');
            const tabKasir = document.getElementById('tab-kasir');
            const indAdmin = document.getElementById('indicator-admin');
            const indKasir = document.getElementById('indicator-kasir');
            
            const roleInput = document.getElementById('role-input');
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');

            roleInput.value = role;

            if (role === 'admin') {
                // Aktifkan tab Admin
                tabAdmin.classList.replace('text-slate-400', 'text-white');
                tabAdmin.classList.replace('font-medium', 'font-semibold');
                indAdmin.classList.replace('w-0', 'w-full');

                // Nonaktifkan tab Kasir
                tabKasir.classList.replace('text-white', 'text-slate-400');
                tabKasir.classList.replace('font-semibold', 'font-medium');
                indKasir.classList.replace('w-full', 'w-0');

                // Isi akun demo Admin
                usernameInput.value = 'admin';
                passwordInput.value = 'admin123';
            } else {
                // Aktifkan tab Kasir
                tabKasir.classList.replace('text-slate-400', 'text-white');
                tabKasir.classList.replace('font-medium', 'font-semibold');
                indKasir.classList.replace('w-0', 'w-full');

                // Nonaktifkan tab Admin
                tabAdmin.classList.replace('text-white', 'text-slate-400');
                tabAdmin.classList.replace('font-semibold', 'font-medium');
                indAdmin.classList.replace('w-full', 'w-0');

                // Isi akun demo Kasir
                usernameInput.value = 'sari';
                passwordInput.value = 'kasir123';
            }
        }
    </script>
</body>
</html>