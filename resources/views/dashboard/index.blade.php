@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Kuliahku')

@section('content')
<!-- Welcome Header Banner -->
<div class="mb-8 p-6 lg:p-8 rounded-3xl bg-gradient-to-r from-indigo-900/60 via-violet-950/40 to-zinc-900 border border-indigo-500/20 relative overflow-hidden shadow-2xl">
    <div class="absolute right-0 top-0 w-80 h-80 bg-indigo-500/10 rounded-full blur-[80px] -z-10"></div>
    <div class="max-w-2xl">
        <h2 class="text-2xl lg:text-3xl font-bold text-white mb-2">Selamat Datang, {{ $user->name }}!</h2>
        <p class="text-zinc-300 text-sm lg:text-base mb-6 leading-relaxed">
            @if($profile->nim && $profile->jurusan)
                Mahasiswa aktif program studi <strong class="text-indigo-400">{{ $profile->jurusan }}</strong> angkatan {{ $profile->angkatan }}. Tetap semangat dan pantau jadwal perkuliahan Anda di bawah ini!
            @else
                Selamat datang di Kuliahku. Untuk memulai pengisian KRS dan mencatat jadwal Anda, silakan lengkapi profil terlebih dahulu.
            @endif
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('krs.index') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition duration-200 shadow-lg shadow-indigo-600/20 cursor-pointer">
                Isi Rencana Studi (KRS)
            </a>
            <a href="{{ route('profile.show') }}" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 text-sm font-semibold rounded-xl border border-zinc-700 transition duration-200 cursor-pointer">
                Lengkapi Profil
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat 1: Total SKS -->
    <div class="p-5 bg-zinc-900/50 border border-zinc-800 rounded-2xl flex items-center justify-between shadow-lg">
        <div>
            <span class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Total SKS Diambil</span>
            <span class="text-2xl font-bold text-white">{{ $totalSks }} <span class="text-sm font-medium text-zinc-500">/ 24</span></span>
        </div>
        <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-400 border border-indigo-500/20">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
        </div>
    </div>

    <!-- Stat 2: Total Courses -->
    <div class="p-5 bg-zinc-900/50 border border-zinc-800 rounded-2xl flex items-center justify-between shadow-lg">
        <div>
            <span class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Jumlah Mata Kuliah</span>
            <span class="text-2xl font-bold text-white">{{ $totalCourses }} <span class="text-sm font-medium text-zinc-500">MK</span></span>
        </div>
        <div class="p-3 bg-violet-500/10 rounded-xl text-violet-400 border border-violet-500/20">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
        </div>
    </div>

    <!-- Stat 3: Assignments -->
    <div class="p-5 bg-zinc-900/50 border border-zinc-800 rounded-2xl flex items-center justify-between shadow-lg">
        <div>
            <span class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Kegiatan / Tugas</span>
            <span class="text-2xl font-bold text-white">{{ $upcomingAssignments->count() }} <span class="text-sm font-medium text-zinc-500">Aktif</span></span>
        </div>
        <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400 border border-emerald-500/20">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
        </div>
    </div>

    <!-- Stat 4: Reminders -->
    <div class="p-5 bg-zinc-900/50 border border-zinc-800 rounded-2xl flex items-center justify-between shadow-lg">
        <div>
            <span class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1">Pengingat Jadwal</span>
            <span class="text-2xl font-bold text-white">{{ $activeReminders->count() }} <span class="text-sm font-medium text-zinc-500">Antrean</span></span>
        </div>
        <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400 border border-amber-500/20">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Section: Today's Schedule -->
    <div class="lg:col-span-2 space-y-6">
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-2xl shadow-xl flex flex-col h-full justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-white">Jadwal Kuliah Hari Ini</h3>
                    <span class="text-xs font-semibold px-2.5 py-1 bg-zinc-800 text-zinc-400 rounded-lg">
                        {{ date('l') == 'Sunday' ? 'Hari Libur' : date('d M Y') }}
                    </span>
                </div>

                @if($todaySchedules->isEmpty())
                    <div class="text-center py-10">
                        <div class="w-12 h-12 rounded-full bg-zinc-800/60 flex items-center justify-center mx-auto mb-3 text-zinc-500 border border-zinc-800">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-zinc-500 text-sm">Tidak ada jadwal perkuliahan hari ini.</p>
                        <a href="{{ route('schedule.index') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold text-xs inline-block mt-2">Lihat jadwal mingguan &rarr;</a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($todaySchedules as $sched)
                            <div class="p-4 bg-zinc-950/60 border border-zinc-800/80 hover:border-zinc-700/80 rounded-xl flex items-center justify-between transition-colors duration-200">
                                <div class="flex items-start gap-4">
                                    <div class="p-2.5 bg-indigo-500/10 text-indigo-400 rounded-lg border border-indigo-500/20 font-mono text-xs font-semibold shrink-0">
                                        {{ substr($sched->jam_mulai, 0, 5) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sm text-zinc-200">{{ $sched->mataKuliah->nama }}</h4>
                                        <span class="text-xs text-zinc-500 block mt-0.5">Kode: {{ $sched->mataKuliah->kode }} | Kelas: {{ $sched->ruangan }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-block px-3 py-1 bg-zinc-900 border border-zinc-800 rounded-lg text-xs font-semibold text-zinc-400">
                                        {{ substr($sched->jam_mulai, 0, 5) }} - {{ substr($sched->jam_selesai, 0, 5) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <div class="mt-6 border-t border-zinc-800/60 pt-4 flex justify-between items-center text-xs">
                <span class="text-zinc-500">Pastikan Anda datang tepat waktu!</span>
                <a href="{{ route('schedule.index') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Tampilkan Semua Jadwal &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Right Section: Quick Reminders & Assignments -->
    <div class="space-y-6">
        <!-- Upcoming Assignments Panel -->
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-2xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Tugas & Kegiatan Terdekat</h3>
            
            @if($upcomingAssignments->isEmpty())
                <div class="text-center py-6">
                    <svg class="w-8 h-8 text-zinc-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="text-zinc-500 text-xs">Bebas dari tugas! Tidak ada deadline terdekat.</p>
                </div>
            @else
                <div class="space-y-3.5">
                    @foreach($upcomingAssignments as $asgn)
                        @php
                            $diffDays = now()->diffInDays(\Carbon\Carbon::parse($asgn->due_date), false);
                            $badgeColor = 'bg-zinc-800 text-zinc-400';
                            if ($diffDays <= 2) {
                                $badgeColor = 'bg-rose-500/10 text-rose-400 border border-rose-500/20';
                            } elseif ($diffDays <= 5) {
                                $badgeColor = 'bg-amber-500/10 text-amber-400 border border-amber-500/20';
                            }
                        @endphp
                        <div class="p-3.5 bg-zinc-950/40 border border-zinc-800/60 rounded-xl hover:border-zinc-700/60 transition duration-150">
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="font-semibold text-sm text-zinc-300 truncate">{{ $asgn->judul }}</h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0 {{ $badgeColor }}">
                                    {{ $diffDays < 0 ? 'Terlambat' : ($diffDays == 0 ? 'Hari Ini' : ($diffDays == 1 ? 'Besok' : $diffDays . ' Hari')) }}
                                </span>
                            </div>
                            <span class="text-xs text-zinc-500 block mt-1">Mata Kuliah: {{ $asgn->mataKuliah->nama ?? 'Umum/Mandiri' }}</span>
                            <span class="text-[11px] text-zinc-600 block mt-0.5">Batas: {{ \Carbon\Carbon::parse($asgn->due_date)->format('d F Y') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <a href="{{ route('assignments.index') }}" class="block text-center text-xs font-semibold text-indigo-400 hover:text-indigo-300 mt-4 pt-3 border-t border-zinc-800/40">
                Kelola Semua Tugas &rarr;
            </a>
        </div>

        <!-- Reminders List Panel -->
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-2xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Pengingat Akademik</h3>

            @if($activeReminders->isEmpty())
                <div class="text-center py-6">
                    <svg class="w-8 h-8 text-zinc-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <p class="text-zinc-500 text-xs">Belum ada pengingat terjadwal.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($activeReminders as $rem)
                        <div class="p-3 bg-zinc-950/40 border border-zinc-800/60 rounded-xl flex items-center justify-between">
                            <div class="overflow-hidden pr-2">
                                <h4 class="font-semibold text-xs text-zinc-300 truncate">{{ $rem->title }}</h4>
                                <span class="text-[10px] text-zinc-500 block mt-0.5">{{ \Carbon\Carbon::parse($rem->remind_at)->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <!-- Delete Quick Icon -->
                            <form action="{{ route('reminders.destroy', $rem->id) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-zinc-600 hover:text-rose-400 rounded-lg hover:bg-rose-500/10 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <a href="{{ route('reminders.index') }}" class="block text-center text-xs font-semibold text-indigo-400 hover:text-indigo-300 mt-4 pt-3 border-t border-zinc-800/40">
                Kelola Semua Pengingat &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
