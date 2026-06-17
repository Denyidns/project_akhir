<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\JadwalKuliah;
use App\Models\semester;
use App\Models\tugas;
use App\Models\Reminder;
use App\Models\Profilmahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndUsersSeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Satu', 'password' => bcrypt('password')]
        );
        $user->assignRole('admin');

        $s1 = semester::firstOrCreate(['nama' => 'Ganjil', 'tahun' => '2026'], ['aktif' => true]);

        $d1 = Dosen::firstOrCreate(['email' => 'budi@example.com'], ['nama' => 'Dr. Budi', 'nidn' => '123456', 'phone' => '08123456789']);

        $m1 = MataKuliah::firstOrCreate(['kode' => 'MK001'], ['nama' => 'Pemrograman', 'sks' => 3, 'semester_id' => $s1->id, 'dosen_id' => $d1->id]);

        JadwalKuliah::firstOrCreate(['mata_kuliah_id' => $m1->id, 'hari' => 'Senin'], ['jam_mulai' => '09:00', 'jam_selesai' => '11:00', 'ruangan' => 'R101']);

        tugas::firstOrCreate(['judul' => 'Tugas 1', 'mata_kuliah_id' => $m1->id], ['deskripsi' => 'Kerjakan soal 1-5', 'due_date' => now()->addWeek(), 'user_id' => $user->id]);

        Reminder::firstOrCreate(['title' => 'Bayar SPP', 'user_id' => $user->id], ['body' => 'Jangan lupa bayar SPP', 'remind_at' => now()->addDays(3)]);

        Profilmahasiswa::firstOrCreate(['user_id' => $user->id], ['nim' => '20012345', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2022, 'alamat' => 'Jl. Merdeka']);
    }
}
