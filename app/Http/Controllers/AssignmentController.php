<?php

namespace App\Http\Controllers;

use App\Models\tugas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        if (!$profile) {
            return redirect()->route('profile.show')->with('warning', 'Harap isi profil Anda terlebih dahulu.');
        }

        $enrolledCourses = $profile->mataKuliahs;
        $courseIds = $enrolledCourses->pluck('id')->toArray();

        // Get course assignments AND student's custom assignments
        $assignments = tugas::whereIn('mata_kuliah_id', $courseIds)
            ->orWhere('user_id', $user->id)
            ->with('mataKuliah')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('assignments.index', compact('assignments', 'enrolledCourses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'mata_kuliah_id' => 'nullable|exists:mata_kuliahs,id',
            'due_date' => 'required|date',
        ]);

        tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'due_date' => $request->due_date,
            'user_id' => Auth::id(), // marked as user's task
        ]);

        return redirect()->route('assignments.index')->with('success', 'Tugas/kegiatan baru berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $assignment = tugas::findOrFail($id);

        // Allow deletion if the user is the creator of this task
        if ($assignment->user_id === Auth::id()) {
            $assignment->delete();
            return redirect()->route('assignments.index')->with('success', 'Tugas berhasil dihapus.');
        }

        return redirect()->route('assignments.index')->with('error', 'Anda tidak memiliki akses untuk menghapus tugas mata kuliah utama.');
    }
}
