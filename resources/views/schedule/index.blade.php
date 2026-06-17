@extends('layouts.app')

@section('title', 'Jadwal Kuliah')
@section('page_title', 'Jadwal Perkuliahan Mingguan')

@section('content')
<div class="space-y-8">
    <!-- Help Tip Banner -->
    <div class="p-4 bg-indigo-500/5 border border-indigo-500/10 text-indigo-300 rounded-2xl text-xs flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Jadwal perkuliahan di bawah ini otomatis disinkronkan dengan mata kuliah yang Anda daftarkan di menu KRS (Rencana Studi).</span>
    </div>

    <!-- Day Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($orderedSchedules as $day => $daySchedules)
            <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl flex flex-col justify-between">
                <div>
                    <!-- Day Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-zinc-800/80 mb-5">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                            <h3 class="text-base font-bold text-white">{{ $day }}</h3>
                        </div>
                        <span class="text-xs font-semibold px-2 py-0.5 bg-zinc-800/80 border border-zinc-700 text-zinc-400 rounded-lg">
                            {{ $daySchedules->count() }} Kelas
                        </span>
                    </div>

                    @if($daySchedules->isEmpty())
                        <div class="text-center py-10">
                            <div class="w-10 h-10 rounded-full bg-zinc-800/40 border border-zinc-850 flex items-center justify-center mx-auto mb-2.5 text-zinc-650">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707-.707m12.728 0l-.707-.707M6.343 6.364l-.707-.707M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-zinc-600 text-xs font-medium">Bebas kelas kuliah.</p>
                        </div>
                    @else
                        <!-- Timeline List -->
                        <div class="relative pl-4 border-l border-zinc-800/60 space-y-6">
                            @foreach($daySchedules as $sched)
                                <div class="relative">
                                    <!-- Timeline indicator dot -->
                                    <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full bg-zinc-900 border-2 border-indigo-500 ring-4 ring-zinc-950"></span>
                                    
                                    <div class="p-4 bg-zinc-950/60 border border-zinc-800/60 hover:border-zinc-700/60 rounded-2xl transition duration-150">
                                        <div class="flex items-start justify-between gap-1.5 mb-1.5">
                                            <span class="text-[10px] font-bold text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded-lg border border-indigo-500/10 font-mono">
                                                {{ substr($sched->jam_mulai, 0, 5) }} - {{ substr($sched->jam_selesai, 0, 5) }}
                                            </span>
                                            <span class="text-[10px] font-semibold text-zinc-500 bg-zinc-900 border border-zinc-850 px-1.5 py-0.5 rounded-md">
                                                Ruang {{ $sched->ruangan }}
                                            </span>
                                        </div>
                                        
                                        <h4 class="font-bold text-sm text-zinc-200 mt-1leading-snug">{{ $sched->mataKuliah->nama }}</h4>
                                        
                                        <div class="mt-3 pt-2 border-t border-zinc-800/50 flex flex-col gap-1 text-[11px] text-zinc-500">
                                            <div class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-zinc-650" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span class="truncate">{{ $sched->mataKuliah->dosen->nama ?? 'Belum Ditentukan' }}</span>
                                            </div>
                                            <div class="flex items-center gap-1.5 justify-between">
                                                <span class="font-mono">Kode: {{ $sched->mataKuliah->kode }}</span>
                                                <span class="font-semibold text-zinc-400">{{ $sched->mataKuliah->sks }} SKS</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
