<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display dashboard dengan statistik.
     */
    public function index(): View
    {
        $user = Auth::user();
        
        // Statistik Tugas
        $totalTasks = $user->assignments()->count();
        $pendingTasks = $user->assignments()->where('status', 'Pending')->count();
        $completedTasks = $user->assignments()->where('status', 'Selesai')->count();
        
        // Jadwal Hari Ini
        $dayMap = [
            'monday' => 'senin',
            'tuesday' => 'selasa',
            'wednesday' => 'rabu',
            'thursday' => 'kamis',
            'friday' => 'jumat',
            'saturday' => 'sabtu',
            'sunday' => 'minggu',
        ];
        $todayEnglish = strtolower(now()->format('l'));
        $todayIndonesian = $dayMap[$todayEnglish] ?? 'senin';

        $todaySchedules = $user->schedules()
            ->where('day', $todayIndonesian)
            ->orderBy('start_time')
            ->get();
        
        // File yang Diupload
        $totalFiles = $user->fileRepositories()->count();
        
        // Skill
        $totalSkills = $user->skills()->count();
        
        // Project
        $totalProjects = $user->projects()->count();
        
        // Sertifikat
        $totalCertificates = $user->certificates()->count();
        
        return view('dashboard', [
            'totalTasks' => $totalTasks,
            'pendingTasks' => $pendingTasks,
            'completedTasks' => $completedTasks,
            'todaySchedules' => $todaySchedules,
            'totalFiles' => $totalFiles,
            'totalSkills' => $totalSkills,
            'totalProjects' => $totalProjects,
            'totalCertificates' => $totalCertificates,
        ]);
    }
}
