@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Mahasiswa')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Profile Card Overview -->
    <div class="space-y-6">
        <div class="p-6 bg-zinc-900/40 border border-zinc-800 rounded-3xl text-center shadow-xl relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-[40px] -z-10"></div>
            
            <div class="relative w-32 h-32 mx-auto mb-5">
                @php
                    $fotoPath = $profile->foto ? asset($profile->foto) : null;
                @endphp
                @if($fotoPath)
                    <img class="w-32 h-32 rounded-2xl object-cover ring-4 ring-indigo-500/20 shadow-2xl" src="{{ $fotoPath }}" alt="{{ $user->name }}">
                @else
                    <div class="w-32 h-32 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center font-bold text-white shadow-2xl text-3xl">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            
            <h3 class="text-xl font-bold text-white mb-1">{{ $user->name }}</h3>
            <span class="inline-block px-3 py-1 bg-zinc-950/80 border border-zinc-800 text-zinc-400 rounded-lg text-xs font-semibold mb-6">
                {{ $profile->nim ?? 'NIM belum diisi' }}
            </span>
            
            <div class="space-y-4 border-t border-zinc-800/80 pt-6 text-left text-sm">
                <div class="flex justify-between py-1.5 border-b border-zinc-800/40">
                    <span class="text-zinc-500">Program Studi</span>
                    <span class="text-zinc-200 font-semibold truncate max-w-[150px]">{{ $profile->jurusan ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-zinc-800/40">
                    <span class="text-zinc-500">Angkatan</span>
                    <span class="text-zinc-200 font-semibold">{{ $profile->angkatan ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-zinc-800/40">
                    <span class="text-zinc-500">Email</span>
                    <span class="text-zinc-200 font-semibold truncate max-w-[150px]">{{ $user->email }}</span>
                </div>
                <div class="flex flex-col py-1.5">
                    <span class="text-zinc-500 mb-1">Alamat Tinggal</span>
                    <p class="text-zinc-300 bg-zinc-950/50 p-3 rounded-xl border border-zinc-800/60 leading-relaxed text-xs">
                        {{ $profile->alamat ?? 'Alamat tinggal belum diisi.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Edit Profile Form -->
    <div class="lg:col-span-2">
        <div class="p-6 lg:p-8 bg-zinc-900/40 border border-zinc-800 rounded-3xl shadow-xl">
            <h3 class="text-lg font-bold text-white mb-2">Edit Informasi Profil</h3>
            <p class="text-zinc-400 text-xs mb-6">Pastikan data yang Anda masukkan sesuai dengan identitas akademik resmi Anda.</p>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                        @error('name')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                        @error('email')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NIM -->
                    <div>
                        <label for="nim" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim', $profile->nim) }}" placeholder="Contoh: 20012345"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                        @error('nim')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="jurusan" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Program Studi (Jurusan)</label>
                        <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $profile->jurusan) }}" placeholder="Contoh: Teknik Informatika"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                        @error('jurusan')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Angkatan -->
                    <div>
                        <label for="angkatan" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Tahun Angkatan</label>
                        <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan', $profile->angkatan) }}" placeholder="Contoh: 2022"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm">
                        @error('angkatan')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Foto Profil (JPEG/PNG/JPG/WEBP)</label>
                        <div class="flex items-center gap-4 bg-zinc-950 border border-zinc-800 rounded-xl p-2.5">
                            <input type="file" name="foto" id="foto" class="hidden" accept="image/*" onchange="document.getElementById('file-chosen').textContent = this.files[0].name">
                            <label for="foto" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 text-xs font-bold rounded-lg border border-zinc-700 cursor-pointer select-none transition">Pilih File</label>
                            <span id="file-chosen" class="text-zinc-500 text-xs truncate max-w-[150px]">Tidak ada file dipilih</span>
                        </div>
                        @error('foto')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" rows="3" placeholder="Jl. Raya Kampus No. 1, Kota..."
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl py-3 px-4 text-zinc-100 placeholder-zinc-700 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-200 text-sm resize-none">{{ old('alamat', $profile->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-semibold rounded-xl transition shadow-lg shadow-indigo-600/20 active:scale-[0.98] cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
