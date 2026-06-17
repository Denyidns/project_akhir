@extends('layouts.app')

@section('title', 'KRS (Rencana Studi)')
@section('page_title', 'Kartu Rencana Studi (KRS)')

@section('content')
<!-- SKS Status Progress Bar -->
<div class="mb-8 p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4">
        <div>
            <h3 class="text-lg font-bold text-white mb-1">Status Pengisian SKS</h3>
            <p class="text-zinc-400 text-xs">Total beban SKS maksimum yang diperbolehkan adalah 24 SKS per semester.</p>
        </div>
        <div class="mt-3 sm:mt-0 font-mono text-xl font-bold {{ $totalSks > 24 ? 'text-rose-400' : ($totalSks >= 20 ? 'text-amber-400' : 'text-emerald-400') }}">
            {{ $totalSks }} <span class="text-zinc-600 text-sm">/ 24 SKS</span>
        </div>
    </div>
    
    @php
        $percentage = min(($totalSks / 24) * 100, 100);
        $barColor = 'from-emerald-500 to-teal-500';
        if ($totalSks > 24) {
            $barColor = 'from-rose-500 to-red-500';
        } elseif ($totalSks >= 20) {
            $barColor = 'from-amber-500 to-orange-500';
        }
    @endphp
    
    <div class="w-full bg-zinc-950 rounded-full h-3 overflow-hidden border border-zinc-800 p-0.5">
        <div class="h-full rounded-full bg-gradient-to-r {{ $barColor }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Section: Enrolled Courses List (2 Columns wide on LG screens) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Mata Kuliah Yang Diambil</h3>
            
            @if($enrolledCourses->isEmpty())
                <div class="text-center py-12 border border-dashed border-zinc-800 rounded-2xl">
                    <div class="w-12 h-12 rounded-full bg-zinc-800/50 flex items-center justify-center mx-auto mb-3 text-zinc-500">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <p class="text-zinc-500 text-sm">Belum ada mata kuliah yang diambil untuk semester ini.</p>
                    <p class="text-zinc-600 text-xs mt-1">Silakan pilih dari daftar mata kuliah yang tersedia di sebelah kanan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-zinc-300">
                        <thead class="text-xs uppercase bg-zinc-950/60 text-zinc-400 border-b border-zinc-800 font-semibold">
                            <tr>
                                <th scope="col" class="px-4 py-3">Kode</th>
                                <th scope="col" class="px-4 py-3">Mata Kuliah</th>
                                <th scope="col" class="px-4 py-3 text-center">SKS</th>
                                <th scope="col" class="px-4 py-3">Dosen Pengampu</th>
                                <th scope="col" class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/50">
                            @foreach($enrolledCourses as $course)
                                <tr class="hover:bg-zinc-800/10 transition-colors">
                                    <td class="px-4 py-3.5 font-mono text-zinc-400 font-semibold">{{ $course->kode }}</td>
                                    <td class="px-4 py-3.5 text-white font-semibold">{{ $course->nama }}</td>
                                    <td class="px-4 py-3.5 text-center font-bold">{{ $course->sks }}</td>
                                    <td class="px-4 py-3.5 text-xs text-zinc-400">{{ $course->dosen->nama ?? 'Dosen Belum Ditentukan' }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form action="{{ route('krs.destroy', $course->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-zinc-500 hover:text-rose-400 rounded-lg hover:bg-rose-500/10 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Section: Available Courses List -->
    <div>
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Kelas Yang Tersedia</h3>
            
            @if($availableCourses->isEmpty())
                <div class="text-center py-8">
                    <svg class="w-8 h-8 text-zinc-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-zinc-500 text-xs">Semua mata kuliah semester aktif telah diambil.</p>
                </div>
            @else
                <div class="space-y-4 max-h-[500px] overflow-y-auto pr-1">
                    @foreach($availableCourses as $course)
                        <div class="p-4 bg-zinc-950/40 border border-zinc-800/80 rounded-2xl flex flex-col justify-between gap-3 hover:border-zinc-700/80 transition duration-150">
                            <div>
                                <div class="flex justify-between items-start mb-1">
                                    <span class="text-[10px] font-mono font-bold text-zinc-500 tracking-wider uppercase bg-zinc-900 border border-zinc-850 px-2 py-0.5 rounded-lg">{{ $course->kode }}</span>
                                    <span class="text-xs font-bold text-indigo-400 bg-indigo-500/10 px-2.5 py-0.5 rounded-full border border-indigo-500/10">{{ $course->sks }} SKS</span>
                                </div>
                                <h4 class="font-bold text-sm text-zinc-200 mt-1.5 leading-snug">{{ $course->nama }}</h4>
                                <span class="text-[11px] text-zinc-500 block mt-1">Dosen: {{ $course->dosen->nama ?? 'Belum Ditentukan' }}</span>
                            </div>
                            
                            <form action="{{ route('krs.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mata_kuliah_id" value="{{ $course->id }}">
                                <button type="submit" 
                                    class="w-full py-2 bg-indigo-600/10 hover:bg-indigo-600 text-indigo-400 hover:text-white font-semibold text-xs rounded-xl border border-indigo-500/20 hover:border-indigo-500 transition duration-200 cursor-pointer text-center">
                                    Ambil Mata Kuliah
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
