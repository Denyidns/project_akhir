@extends('layouts.app')

@section('title', 'Tugas & Kegiatan')
@section('page_title', 'Tugas & Kegiatan Mahasiswa')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Section: Create Custom Task Form -->
    <div class="space-y-6">
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-2">Tambah Kegiatan Mandiri</h3>
            <p class="text-zinc-400 text-xs mb-6">Tambahkan catatan tugas, jadwal praktikum mandiri, atau belajar kelompok Anda.</p>
            
            <form action="{{ route('assignments.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Title -->
                <div>
                    <label for="judul" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Judul Tugas / Kegiatan</label>
                    <input type="text" name="judul" id="judul" placeholder="Contoh: Belajar kelompok UTS" required
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                </div>

                <!-- Course Dropdown -->
                <div>
                    <label for="mata_kuliah_id" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Hubungkan Ke Mata Kuliah</label>
                    <select name="mata_kuliah_id" id="mata_kuliah_id"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm appearance-none cursor-pointer">
                        <option value="">-- Kegiatan Umum / Mandiri --</option>
                        @foreach($enrolledCourses as $course)
                            <option value="{{ $course->id }}">{{ $course->nama }} ({{ $course->kode }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Batas Waktu (Deadline)</label>
                    <input type="date" name="due_date" id="due_date" required value="{{ date('Y-m-d') }}"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-750 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                </div>

                <!-- Description -->
                <div>
                    <label for="deskripsi" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Masukkan instruksi atau detail kegiatan tambahan..."
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm resize-none"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-semibold rounded-xl transition shadow-lg shadow-indigo-600/20 active:scale-[0.98] cursor-pointer text-center text-sm">
                    Tambahkan Kegiatan
                </button>
            </form>
        </div>
    </div>

    <!-- Right Section: Assignments List -->
    <div class="lg:col-span-2">
        <div class="p-6 lg:p-8 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-6">Daftar Tugas & Agenda Aktif</h3>
            
            @if($assignments->isEmpty())
                <div class="text-center py-16 border border-dashed border-zinc-800 rounded-2xl">
                    <div class="w-12 h-12 rounded-full bg-zinc-800/60 flex items-center justify-center mx-auto mb-3 text-zinc-500 border border-zinc-800">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                        </svg>
                    </div>
                    <p class="text-zinc-500 text-sm">Tidak ada tugas atau kegiatan aktif.</p>
                    <p class="text-zinc-600 text-xs mt-1">Gunakan panel kiri untuk membuat rencana kegiatan belajar mandiri Anda.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($assignments as $asgn)
                        @php
                            $isCustom = ($asgn->user_id === Auth::id());
                            $diffDays = now()->diffInDays(\Carbon\Carbon::parse($asgn->due_date), false);
                            
                            $badgeColor = 'bg-zinc-800 border-zinc-700 text-zinc-400';
                            if ($diffDays < 0) {
                                $badgeColor = 'bg-rose-500/10 border-rose-500/20 text-rose-400';
                            } elseif ($diffDays <= 2) {
                                $badgeColor = 'bg-amber-500/10 border-amber-500/20 text-amber-400';
                            } elseif ($diffDays <= 5) {
                                $badgeColor = 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400';
                            }
                        @endphp
                        <div class="p-5 bg-zinc-950/60 border border-zinc-800/80 hover:border-zinc-750 rounded-2xl transition duration-150 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-base text-zinc-100 leading-snug">{{ $asgn->judul }}</h4>
                                    <span class="text-[10px] font-semibold border px-2 py-0.5 rounded-lg {{ $badgeColor }}">
                                        @if($diffDays < 0)
                                            Terlewat {{ abs($diffDays) }} hari
                                        @elseif($diffDays == 0)
                                            Hari ini
                                        @elseif($diffDays == 1)
                                            Besok
                                        @else
                                            H-{{ $diffDays }}
                                        @endif
                                    </span>
                                    @if($isCustom)
                                        <span class="text-[10px] font-semibold bg-violet-500/10 border border-violet-500/20 text-violet-400 px-2 py-0.5 rounded-lg">Mandiri</span>
                                    @else
                                        <span class="text-[10px] font-semibold bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 px-2 py-0.5 rounded-lg">Kuliah Utama</span>
                                    @endif
                                </div>
                                
                                @if($asgn->deskripsi)
                                    <p class="text-zinc-400 text-xs leading-relaxed">{{ $asgn->deskripsi }}</p>
                                @endif
                                
                                <div class="flex flex-wrap gap-x-4 gap-y-1.5 pt-1 text-[11px] text-zinc-500">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>Mata Kuliah: {{ $asgn->mataKuliah->nama ?? 'Lainnya / Umum' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Batas: {{ \Carbon\Carbon::parse($asgn->due_date)->format('d F Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($isCustom)
                                <form action="{{ route('assignments.destroy', $asgn->id) }}" method="POST" class="shrink-0 self-end sm:self-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="p-2 text-zinc-600 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/10 rounded-xl transition cursor-pointer">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
