<?php

namespace App\Http\Controllers;

use App\Models\semester;
use App\Models\JadwalKuliah;
use App\Models\tugas;
use App\Models\Reminder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ensure student has a profile
        $profile = $user->profilmahasiswa;
        if (!$profile) {
            // Create a fallback profile if it somehow doesn't exist
            $profile = \App\Models\Profilmahasiswa::create([
                'user_id' => $user->id,
                'angkatan' => date('Y'),
            ]);
        }

        $activeSemester = semester::where('aktif', true)->first();

        // Enrolled courses (KRS)
        $enrolledCourses = $profile->mataKuliahs()->with(['dosen', 'semester'])->get();
        $courseIds = $enrolledCourses->pluck('id')->toArray();

        // Calculate statistics
        $totalSks = $enrolledCourses->sum('sks');
        $totalCourses = $enrolledCourses->count();

        // Today's schedule
        $todayEnglish = date('l');
        $daysMapping = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $todayIndonesian = $daysMapping[$todayEnglish] ?? 'Senin';

        $todaySchedules = JadwalKuliah::whereIn('mata_kuliah_id', $courseIds)
            ->where('hari', $todayIndonesian)
            ->with('mataKuliah')
            ->orderBy('jam_mulai')
            ->get();

        // Weekly schedule overview
        $weeklySchedules = JadwalKuliah::whereIn('mata_kuliah_id', $courseIds)
            ->with('mataKuliah.dosen')
            ->get()
            ->groupBy('hari');

        // Upcoming assignments
        $upcomingAssignments = tugas::where(function ($query) use ($courseIds, $user) {
                $query->whereIn('mata_kuliah_id', $courseIds)
                      ->orWhere('user_id', $user->id);
            })
            ->where('due_date', '>=', now()->toDateString())
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // Active reminders
        $activeReminders = Reminder::where('user_id', $user->id)
            ->orderBy('remind_at', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'profile',
            'activeSemester',
            'enrolledCourses',
            'totalSks',
            'totalCourses',
            'todaySchedules',
            'weeklySchedules',
            'upcomingAssignments',
            'activeReminders'
        ));
    }
}
