@extends('layouts.app')

@section('title', 'Pengingat')
@section('page_title', 'Pengingat & Alarm Studi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Section: Create Reminder Form -->
    <div class="space-y-6">
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-2">Buat Pengingat Baru</h3>
            <p class="text-zinc-400 text-xs mb-6">Atur alarm notifikasi untuk pembayaran kuliah, jadwal bimbingan, atau deadline registrasi.</p>
            
            <form action="{{ route('reminders.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Perihal Pengingat</label>
                    <input type="text" name="title" id="title" placeholder="Contoh: Bayar SPP Semester Genap" required
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                </div>

                <!-- Remind At (Datetime) -->
                <div>
                    <label for="remind_at" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Waktu Alarm (Tanggal & Jam)</label>
                    <input type="datetime-local" name="remind_at" id="remind_at" required value="{{ date('Y-m-d\TH:i') }}"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                </div>

                <!-- Body / Details -->
                <div>
                    <label for="body" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Catatan Tambahan</label>
                    <textarea name="body" id="body" rows="3" placeholder="Masukkan detail instruksi, berkas yang harus dibawa, dll..."
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm resize-none"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-semibold rounded-xl transition shadow-lg shadow-indigo-600/20 active:scale-[0.98] cursor-pointer text-center text-sm">
                    Pasang Pengingat
                </button>
            </form>
        </div>
    </div>

    <!-- Right Section: Reminders Queue List -->
    <div class="lg:col-span-2">
        <div class="p-6 lg:p-8 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-6">Daftar Pengingat Mendatang</h3>
            
            @if($reminders->isEmpty())
                <div class="text-center py-16 border border-dashed border-zinc-800 rounded-2xl">
                    <div class="w-12 h-12 rounded-full bg-zinc-800/60 flex items-center justify-center mx-auto mb-3 text-zinc-500 border border-zinc-800">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="text-zinc-500 text-sm">Tidak ada antrean pengingat aktif.</p>
                    <p class="text-zinc-600 text-xs mt-1">Anda akan menerima alert pengingat akademik yang Anda pasang secara berkala.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($reminders as $rem)
                        @php
                            $isOverdue = \Carbon\Carbon::parse($rem->remind_at)->isPast();
                            $statusColor = $isOverdue ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20';
                        @endphp
                        <div class="p-5 bg-zinc-950/60 border border-zinc-800/80 hover:border-zinc-750 rounded-2xl transition duration-150 flex items-start justify-between gap-4">
                            <div class="space-y-2 overflow-hidden">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-base text-zinc-100 leading-snug truncate">{{ $rem->title }}</h4>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-lg border {{ $statusColor }}">
                                        {{ $isOverdue ? 'Sudah Lewat' : 'Terjadwal' }}
                                    </span>
                                </div>
                                
                                @if($rem->body)
                                    <p class="text-zinc-400 text-xs leading-relaxed">{{ $rem->body }}</p>
                                @endif
                                
                                <div class="flex items-center gap-1.5 text-[11px] text-zinc-500 pt-1">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Alarm Berbunyi: {{ \Carbon\Carbon::parse($rem->remind_at)->format('d F Y, \J\a\m H:i') }} WIB</span>
                                </div>
                            </div>

                            <form action="{{ route('reminders.destroy', $rem->id) }}" method="POST" class="shrink-0 self-center">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    class="p-2 text-zinc-600 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/10 rounded-xl transition cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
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
