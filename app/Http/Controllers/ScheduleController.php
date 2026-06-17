<?php

namespace App\Http\Controllers;

use App\Models\JadwalKuliah;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profilmahasiswa;

        if (!$profile) {
            return redirect()->route('profile.show')->with('warning', 'Harap isi profil Anda terlebih dahulu.');
        }

        $courseIds = $profile->mataKuliahs()->pluck('mata_kuliahs.id')->toArray();

        $schedules = JadwalKuliah::whereIn('mata_kuliah_id', $courseIds)
            ->with(['mataKuliah.dosen', 'mataKuliah.semester'])
            ->get();

        // Sort days logically
        $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        
        $schedulesByDay = $schedules->groupBy('hari');

        // Order the groups based on the days order
        $orderedSchedules = [];
        foreach ($daysOrder as $day) {
            if ($schedulesByDay->has($day)) {
                $orderedSchedules[$day] = $schedulesByDay->get($day)->sortBy('jam_mulai');
            } else {
                $orderedSchedules[$day] = collect(); // Keep empty collection for structural display
            }
        }

        return view('schedule.index', compact('orderedSchedules'));
    }
}
