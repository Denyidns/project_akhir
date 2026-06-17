<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kuliahku') - Kuliah App</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(24, 24, 27, 0.5);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(63, 63, 70, 0.5);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(82, 82, 91, 0.7);
        }
    </style>
</head>
<body class="h-full flex flex-col md:flex-row bg-zinc-950 text-zinc-100 antialiased overflow-hidden">
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-zinc-900 border-b md:border-b-0 md:border-r border-zinc-800 flex flex-col shrink-0 z-30">
        <!-- Sidebar Header -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-zinc-800 bg-zinc-900/50 backdrop-blur">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                <span class="p-2 bg-gradient-to-tr from-indigo-600 to-violet-500 rounded-xl shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-200 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <span class="font-bold text-lg bg-gradient-to-r from-zinc-50 to-zinc-200 bg-clip-text text-transparent">Kuliahku</span>
            </a>
            
            <!-- Mobile Menu Toggle Button -->
            <button id="mobile-menu-toggle" class="md:hidden p-2 text-zinc-400 hover:text-white rounded-lg focus:outline-none">
                <svg id="menu-icon-open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="menu-icon-close" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav id="sidebar-menu" class="hidden md:flex flex-col flex-1 py-6 px-4 space-y-1.5 overflow-y-auto bg-zinc-900/30">
            @php
                $navItems = [
                    ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z'],
                    ['route' => 'krs.index', 'label' => 'KRS (Rencana Studi)', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'schedule.index', 'label' => 'Jadwal Kuliah', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'assignments.index', 'label' => 'Tugas & Kegiatan', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    ['route' => 'reminders.index', 'label' => 'Pengingat', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                    ['route' => 'profile.show', 'label' => 'Profil Saya', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ];
            @endphp
            
            @foreach($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['route']);
                @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ $isActive ? 'bg-indigo-600/10 text-indigo-400 font-medium border border-indigo-500/20 shadow-[inset_0_1px_0_0_rgba(99,102,241,0.1)]' : 'text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800/50 border border-transparent' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $isActive ? 'text-indigo-400' : 'text-zinc-500 group-hover:text-zinc-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <!-- Divider -->
            <div class="h-px bg-zinc-800/80 my-4"></div>

            <!-- Profile Overview in Sidebar Footer -->
            <div class="mt-auto p-4 rounded-2xl bg-zinc-800/40 border border-zinc-800/50 flex items-center gap-3">
                @php
                    $user = Auth::user();
                    $profile = $user->profilmahasiswa;
                    $fotoPath = ($profile && $profile->foto) ? asset($profile->foto) : null;
                @endphp
                @if($fotoPath)
                    <img class="w-10 h-10 rounded-xl object-cover ring-2 ring-indigo-500/20 shadow-md" src="{{ $fotoPath }}" alt="{{ $user->name }}">
                @else
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center font-bold text-white shadow-md text-sm">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <div class="overflow-hidden">
                    <h4 class="font-semibold text-sm text-zinc-100 truncate">{{ $user->name }}</h4>
                    <p class="text-xs text-zinc-400 truncate">{{ $profile->nim ?? 'NIM belum diisi' }}</p>
                </div>
            </div>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-zinc-400 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent transition-all duration-200 cursor-pointer">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Workspace -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto relative z-10 bg-zinc-950">
        <!-- Top bar (only desktop info) -->
        <header class="h-16 border-b border-zinc-900 bg-zinc-950/60 backdrop-blur-md sticky top-0 z-20 flex items-center justify-between px-6 lg:px-8">
            <div>
                <h1 class="text-lg font-semibold text-zinc-200">@yield('page_title', 'Dashboard')</h1>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Academic Year/Semester Info Tag -->
                @php
                    $activeSemester = \App\Models\semester::where('aktif', true)->first();
                @endphp
                @if($activeSemester)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Semester {{ $activeSemester->nama }} (TA {{ $activeSemester->tahun }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                        Semester Tidak Aktif
                    </span>
                @endif

                <!-- Filament Admin Shortcut if User is Admin -->
                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ url('/admin') }}" class="px-3.5 py-1.5 text-xs font-medium text-amber-400 bg-amber-500/10 hover:bg-amber-500/20 rounded-lg border border-amber-500/30 transition duration-200">
                        Panel Admin
                    </a>
                @endif
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="flex-1 p-6 lg:p-8">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl flex items-center gap-3 shadow-lg">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl flex items-center gap-3 shadow-lg">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-6 p-4 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-xl flex items-center gap-3 shadow-lg">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('warning') }}</span>
                </div>
            @endif

            <!-- Main Yield -->
            @yield('content')
        </div>
        
        <!-- Footer -->
        <footer class="py-6 px-8 border-t border-zinc-900 bg-zinc-950 text-center text-xs text-zinc-500">
            &copy; {{ date('Y') }} KuliahKu. Built for students with premium aesthetics.
        </footer>
    </main>

    <!-- Custom Script for Responsive Menu -->
    <script>
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            var sidebar = document.getElementById('sidebar-menu');
            var openIcon = document.getElementById('menu-icon-open');
            var closeIcon = document.getElementById('menu-icon-close');
            
            sidebar.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>
</body>
</html>
