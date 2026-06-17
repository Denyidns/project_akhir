<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950 text-zinc-100 scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KuliahKu – Asisten Studi & Dashboard Kuliahku</title>
    <meta name="description" content="Kelola KRS, pantau jadwal kuliah, lacak deadline tugas, dan atur reminder pintar bersama KuliahKu.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        /* Floating background animations */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-15px) scale(1.03); }
        }
        .animate-float {
            animation: float-slow 6s ease-in-out infinite;
        }
        
        /* Premium Glassmorphism */
        .glass-panel {
            background: rgba(18, 18, 24, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .glass-card-feature {
            background: rgba(24, 24, 27, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card-feature:hover {
            transform: translateY(-6px);
            background: rgba(30, 30, 40, 0.6);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 16px 36px -12px rgba(99, 102, 241, 0.15);
        }
        
    </style>
</head>
<body class="h-full bg-zinc-950 antialiased overflow-x-hidden selection:bg-indigo-500 selection:text-white relative">

    <!-- Ambient Glowing Orbs -->
    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-indigo-600/10 rounded-full filter blur-[140px] -z-10 animate-float"></div>
    <div class="absolute top-[30%] right-[-10%] w-[600px] h-[600px] bg-violet-600/10 rounded-full filter blur-[150px] -z-10 animate-float" style="animation-delay: 2s"></div>

    <!-- ===== NAVIGATION BAR ===== -->
    <header class="sticky top-0 z-50 w-full border-b border-zinc-900 bg-zinc-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Left brand (empty or simple logo for centring links) -->
                <div class="flex items-center gap-2">
                    <span class="p-1.5 bg-gradient-to-tr from-indigo-600 to-violet-500 rounded-lg flex items-center justify-center">
                        <svg class="w-4.5 h-4.5 text-white" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Book Pages on the Left -->
                            <path d="M15 35C25 30 40 32 50 38V88C40 82 25 80 15 85V35Z" fill="currentColor" opacity="0.3" />
                            <path d="M20 32C30 27 45 29 55 35V85C45 79 30 77 20 82V32Z" fill="currentColor" opacity="0.6" />
                            <path d="M25 29C35 24 50 26 60 32V82C50 76 35 74 25 79V29Z" fill="currentColor" />
                            <!-- Spine Line -->
                            <path d="M60 32V82" stroke="currentColor" stroke-width="6" stroke-linecap="round" />
                            <!-- K-Checkmark on the Right -->
                            <path d="M60 55L75 75L95 35" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M78 68L95 82" stroke="currentColor" stroke-width="8" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="text-sm font-bold tracking-tight text-zinc-200">KuliahKu</span>
                </div>

                <!-- Center Links -->
                <nav class="hidden md:flex items-center gap-8 text-xs font-semibold text-zinc-400">
                    <a href="#fitur" class="hover:text-zinc-100 transition duration-200">Fitur Utama</a>
                    <a href="#preview-showcase" class="hover:text-zinc-100 transition duration-200">Dasbor Studi</a>
                    <a href="#tentang" class="hover:text-zinc-100 transition duration-200">Tentang Aplikasi</a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 text-zinc-400 hover:text-zinc-100 text-xs font-semibold transition duration-200">
                            Masuk Dasbor
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-zinc-400 hover:text-zinc-100 text-xs font-semibold transition duration-200">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-zinc-100 text-xs font-bold rounded-xl border border-zinc-800 hover:border-zinc-700 transition duration-200 cursor-pointer">
                                Daftar Baru
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- ===== MAIN HERO SECTION ===== -->
    <section class="relative pt-12 pb-20 overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(to bottom, rgba(9, 9, 11, 0.8), rgba(9, 9, 11, 0.96)), url('/workspace_hero_bg.png');">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <!-- Icon Logo -->
            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 bg-gradient-to-tr from-indigo-600 to-violet-500 rounded-3xl flex items-center justify-center shadow-xl shadow-indigo-500/10">
                    <!-- Stylized Book & Checkmark-K SVG -->
                    <svg class="w-14 h-14 text-white animate-pulse" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Book Pages on the Left -->
                        <path d="M15 35C25 30 40 32 50 38V88C40 82 25 80 15 85V35Z" fill="currentColor" opacity="0.3" />
                        <path d="M20 32C30 27 45 29 55 35V85C45 79 30 77 20 82V32Z" fill="currentColor" opacity="0.6" />
                        <path d="M25 29C35 24 50 26 60 32V82C50 76 35 74 25 79V29Z" fill="currentColor" />
                        <!-- Spine Line -->
                        <path d="M60 32V82" stroke="currentColor" stroke-width="6" stroke-linecap="round" />
                        <!-- K-Checkmark on the Right -->
                        <path d="M60 55L75 75L95 35" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M78 68L95 82" stroke="currentColor" stroke-width="8" stroke-linecap="round" />
                    </svg>
                </div>
            </div>

            <!-- Brand name -->
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-2 tracking-tight">
                KuliahKu<span class="text-indigo-500">.</span>
            </h1>

            <!-- Subtitle badge -->
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold mb-6">
                <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span>
                Sistem Informasi Studi & Manajemen Tugas
            </div>

            <!-- Main Title -->
            <h2 class="text-lg sm:text-xl font-bold text-zinc-300 mb-4 tracking-wide">
                Kelola Kuliah & Tugas dalam Satu
            </h2>

            <!-- Paragraph Description -->
            <p class="text-sm sm:text-base text-zinc-400 max-w-2xl mx-auto leading-relaxed mb-8">
                KuliahKu membantu mahasiswa memantau jadwal kuliah, mengelola KRS, memantau tugas dengan reminder otomatis, serta melacak progres belajar harian secara real-time.
            </p>

            <!-- CTA Buttons -->
            <div class="flex items-center justify-center gap-4 max-w-md mx-auto mb-16">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 py-3 px-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-center shadow-lg shadow-indigo-600/20 cursor-pointer text-sm">
                        Buka Dasbor Saya &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}" class="flex-1 py-3.5 px-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-center shadow-lg shadow-indigo-600/20 cursor-pointer text-xs sm:text-sm">
                        Mulai Sekarang (Gratis)
                    </a>
                    <a href="{{ route('login') }}" class="flex-1 py-3.5 px-6 bg-zinc-900 border border-zinc-800 hover:bg-zinc-800 text-zinc-300 font-bold rounded-xl text-center cursor-pointer text-xs sm:text-sm">
                        Demo Akun
                    </a>
                @endauth
            </div>

            <!-- ===== INTERACTIVE SHOWCASE PREVIEW ===== -->
            <div id="preview-showcase" class="max-w-4xl mx-auto rounded-3xl p-4 sm:p-6 shadow-2xl relative overflow-hidden border border-zinc-800/80 bg-zinc-900/40 backdrop-blur-md">
                
                <!-- Mock Titlebar -->
                <div class="flex items-center justify-between border-b border-zinc-800/80 pb-4 mb-6">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 bg-rose-500 rounded-full opacity-90"></span>
                        <span class="w-3 h-3 bg-amber-500 rounded-full opacity-90"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full opacity-90"></span>
                    </div>
                    <span class="text-xs font-semibold text-indigo-400">Progres Studi: 67%</span>
                </div>

                <!-- Preview Grid (Left widget panel, Right deadline card) -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 text-left">
                    <!-- Left stats column -->
                    <div class="md:col-span-7 space-y-4">
                        <!-- Course Widget -->
                        <div class="p-4 bg-zinc-900/85 border border-zinc-800/80 rounded-xl backdrop-blur-md">
                            <span class="block text-[11px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Mata Kuliah</span>
                            <span class="text-2xl font-bold text-white block">8 Matkul</span>
                            <span class="text-xs text-emerald-400 font-medium mt-1 block">24 SKS Diambil</span>
                        </div>
                        
                        <!-- Active Tasks Widget -->
                        <div class="p-4 bg-zinc-900/85 border border-zinc-800/80 rounded-xl backdrop-blur-md">
                            <span class="block text-[11px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tugas Aktif</span>
                            <span class="text-2xl font-bold text-indigo-400 block">4 Tugas</span>
                            <span class="text-xs text-zinc-400 font-medium mt-1 block">2 prioritas tinggi</span>
                        </div>

                        <!-- Completed Tasks Widget -->
                        <div class="p-4 bg-zinc-900/85 border border-zinc-800/80 rounded-xl backdrop-blur-md">
                            <span class="block text-[11px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tugas Selesai</span>
                            <span class="text-2xl font-bold text-emerald-400 block">12 Selesai</span>
                        </div>
                    </div>

                    <!-- Right Deadline Tracker Card -->
                    <div class="md:col-span-5">
                        <div class="bg-rose-950/85 border border-rose-900/50 p-5 rounded-2xl backdrop-blur-md h-full flex flex-col justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-white flex items-center gap-2 mb-4">
                                    <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Deadline Terdekat
                                </h3>
                                <div class="space-y-4">
                                    <!-- Item 1 -->
                                    <div class="p-3 bg-zinc-950/50 border border-zinc-800/40 rounded-xl flex flex-col gap-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[9px] font-extrabold text-rose-400 uppercase tracking-wider">ESOK HARI</span>
                                            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-rose-500/10 text-rose-400 border border-rose-500/20">Penting</span>
                                        </div>
                                        <h4 class="text-xs font-bold text-zinc-200">Tugas Mandiri 4: Integrasi REST API Laravel</h4>
                                        <span class="text-[10px] text-zinc-500 mt-0.5">Mata Kuliah: Pemrograman Web Lanjut</span>
                                    </div>
                                    <!-- Item 2 -->
                                    <div class="p-3 bg-zinc-950/50 border border-zinc-800/40 rounded-xl flex flex-col gap-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[9px] font-extrabold text-amber-400 uppercase tracking-wider">3 HARI LAGI</span>
                                            <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20">Sedang</span>
                                        </div>
                                        <h4 class="text-xs font-bold text-zinc-200">Laporan Progres Pembuatan Model AI</h4>
                                        <span class="text-[10px] text-zinc-500 mt-0.5">Mata Kuliah: Kecerdasan Buatan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES SECTION ===== -->
    <section id="fitur" class="py-20 bg-zinc-900/20 border-t border-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-xs font-bold uppercase tracking-widest text-indigo-400 mb-3">Keunggulan Aplikasi</h2>
                <h3 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Segala Kebutuhan Studi Terintegrasi Maksimal
                </h3>
            </div>

            <!-- Features Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="glass-card-feature p-6 rounded-2xl">
                    <span class="inline-flex p-3 bg-indigo-500/10 rounded-2xl text-indigo-400 mb-4 border border-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" />
                        </svg>
                    </span>
                    <h3 class="text-lg font-bold text-white mb-2">Kartu Rencana Studi</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Input, edit, dan kelola daftar mata kuliah serta beban SKS untuk setiap semester berjalan dengan alur yang praktis.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card-feature p-6 rounded-2xl">
                    <span class="inline-flex p-3 bg-indigo-500/10 rounded-2xl text-indigo-400 mb-4 border border-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                        </svg>
                    </span>
                    <h3 class="text-lg font-bold text-white mb-2">Jadwal Kuliah Harian</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Susun jadwal perkuliahan secara detail beserta ruang kelas, jam mulai, dan dosen pengampu secara otomatis.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card-feature p-6 rounded-2xl">
                    <span class="inline-flex p-3 bg-indigo-500/10 rounded-2xl text-indigo-400 mb-4 border border-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <h3 class="text-lg font-bold text-white mb-2">Pelacak & Pengingat Tugas</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Buat daftar tugas studi, set prioritas, centang saat selesai, dan dapatkan notifikasi sebelum batas waktu pengumpulan tiba.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-card-feature p-6 rounded-2xl">
                    <span class="inline-flex p-3 bg-indigo-500/10 rounded-2xl text-indigo-400 mb-4 border border-indigo-500/20">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                    </span>
                    <h3 class="text-lg font-bold text-white mb-2">Analisis & Statistik</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Visualisasikan persentase penyelesaian tugas Anda dengan diagram donat dan diagram batang untuk memantau produktivitas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer id="tentang" class="border-t border-zinc-900 bg-zinc-950 py-12 text-sm text-zinc-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <!-- Logo & Copyright -->
                <div class="flex items-center gap-3">
                    <span class="p-1.5 bg-gradient-to-tr from-indigo-600/60 to-violet-500/60 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Book Pages on the Left -->
                            <path d="M15 35C25 30 40 32 50 38V88C40 82 25 80 15 85V35Z" fill="currentColor" opacity="0.3" />
                            <path d="M20 32C30 27 45 29 55 35V85C45 79 30 77 20 82V32Z" fill="currentColor" opacity="0.6" />
                            <path d="M25 29C35 24 50 26 60 32V82C50 76 35 74 25 79V29Z" fill="currentColor" />
                            <!-- Spine Line -->
                            <path d="M60 32V82" stroke="currentColor" stroke-width="6" stroke-linecap="round" />
                            <!-- K-Checkmark on the Right -->
                            <path d="M60 55L75 75L95 35" stroke="currentColor" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M78 68L95 82" stroke="currentColor" stroke-width="8" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="font-bold text-zinc-300">KuliahKu</span>
                    <span class="text-zinc-800">|</span>
                    <p>&copy; {{ date('Y') }} KuliahKu. All rights reserved.</p>
                </div>

                <!-- Footer nav -->
                <div class="flex items-center gap-6 text-zinc-400">
                    <a href="#fitur" class="hover:text-zinc-200 transition">Fitur</a>
                    <a href="#preview-showcase" class="hover:text-zinc-200 transition">Dasbor</a>
                    <a href="{{ route('login') }}" class="hover:text-zinc-200 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="hover:text-zinc-200 transition">Daftar</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
