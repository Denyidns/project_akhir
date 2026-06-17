<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        if (!$profile) {
            return redirect()->route('profile.show')->with('warning', 'Harap isi profil Anda terlebih dahulu.');
        }

        $activeSemester = semester::where('aktif', true)->first();
        
        if (!$activeSemester) {
            $enrolledCourses = collect();
            $availableCourses = collect();
            $totalSks = 0;
            return view('krs.index', compact('enrolledCourses', 'availableCourses', 'totalSks', 'activeSemester'))
                ->with('error', 'Tidak ada semester aktif saat ini. Silakan hubungi admin.');
        }

        // Get enrolled courses
        $enrolledCourses = $profile->mataKuliahs()->with('dosen', 'semester')->get();
        $enrolledIds = $enrolledCourses->pluck('id')->toArray();
        $totalSks = $enrolledCourses->sum('sks');

        // Get available courses for active semester
        $availableCourses = MataKuliah::where('semester_id', $activeSemester->id)
            ->whereNotIn('id', $enrolledIds)
            ->with('dosen')
            ->get();

        return view('krs.index', compact('enrolledCourses', 'availableCourses', 'totalSks', 'activeSemester'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        if (!$profile) {
            return redirect()->route('profile.show')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
        ]);

        $course = MataKuliah::findOrFail($request->mata_kuliah_id);
        
        // Check if already enrolled
        if ($profile->mataKuliahs()->where('mata_kuliah_id', $course->id)->exists()) {
            return back()->with('error', 'Mata kuliah ini sudah diambil.');
        }

        // Check SKS limits (standard cap: 24 SKS)
        $currentSks = $profile->mataKuliahs()->sum('sks');
        if ($currentSks + $course->sks > 24) {
            return back()->with('error', 'Gagal mengambil mata kuliah! Total SKS melebihi batas maksimum (24 SKS).');
        }

        // Enroll
        $profile->mataKuliahs()->attach($course->id);

        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        if (!$profile) {
            return redirect()->route('profile.show')->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        // Unenroll
        $profile->mataKuliahs()->detach($id);

        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }
}
