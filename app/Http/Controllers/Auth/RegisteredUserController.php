<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Automatically populate initial data for a rich onboarding experience
        try {
            // Profile
            \App\Models\Profile::create([
                'user_id' => $user->id,
                'bio' => 'Saya adalah mahasiswa yang bersemangat belajar programming',
                'phone' => '08123456789',
                'university' => 'Universitas Negeri Indonesia',
                'major' => 'Teknik Informatika',
                'semester' => 6,
            ]);

            // Schedules
            \App\Models\Schedule::create([
                'user_id' => $user->id,
                'course_name' => 'Pemrograman Web',
                'lecturer' => 'Dr. Budi Santoso',
                'day' => 'senin',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'room' => 'Ruang A201',
            ]);

            \App\Models\Schedule::create([
                'user_id' => $user->id,
                'course_name' => 'Basis Data',
                'lecturer' => 'Prof. Siti Nur',
                'day' => 'selasa',
                'start_time' => '10:00',
                'end_time' => '12:00',
                'room' => 'Ruang B102',
            ]);

            // Assignments
            \App\Models\Assignment::create([
                'user_id' => $user->id,
                'title' => 'Tugas 1: Build Todo App',
                'description' => 'Buat aplikasi todo dengan Laravel dan Vue.js',
                'deadline' => now()->addDays(7),
                'status' => 'Pending',
            ]);

            \App\Models\Assignment::create([
                'user_id' => $user->id,
                'title' => 'Tugas 2: Database Design',
                'description' => 'Design dan implementasi database untuk sistem inventaris',
                'deadline' => now()->addDays(14),
                'status' => 'Pending',
            ]);

            // Skills
            \App\Models\Skill::create([
                'user_id' => $user->id,
                'skill_name' => 'PHP',
                'level' => 'Advanced',
            ]);

            \App\Models\Skill::create([
                'user_id' => $user->id,
                'skill_name' => 'Laravel',
                'level' => 'Intermediate',
            ]);

            \App\Models\Skill::create([
                'user_id' => $user->id,
                'skill_name' => 'JavaScript',
                'level' => 'Intermediate',
            ]);

            // Certificates
            \App\Models\Certificate::create([
                'user_id' => $user->id,
                'title' => 'Certified Laravel Developer',
                'issuer' => 'Laravel.io',
                'issue_date' => now()->subMonths(3),
            ]);

            \App\Models\Certificate::create([
                'user_id' => $user->id,
                'title' => 'AWS Solutions Architect',
                'issuer' => 'Amazon Web Services',
                'issue_date' => now()->subMonths(6),
            ]);

            // Projects
            \App\Models\Project::create([
                'user_id' => $user->id,
                'project_name' => 'StudentHub AI',
                'description' => 'Platform manajemen akademik dengan AI Assistant yang terintegrasi untuk membantu mahasiswa dalam pembelajaran',
                'tech_stack' => 'Laravel 11, Tailwind CSS, MySQL, JavaScript',
                'github_link' => 'https://github.com/example/studenthub-ai',
            ]);

            // Chat AI
            \App\Models\Chat::create([
                'user_id' => $user->id,
                'question' => 'Bagaimana cara membuat relasi many-to-many di Laravel?',
                'answer' => 'Anda dapat membuat relasi many-to-many dengan menggunakan method belongsToMany() di model. Pastikan Anda memiliki tabel pivot yang menghubungkan kedua tabel.',
            ]);

            // File Repository
            \App\Models\FileRepository::create([
                'user_id' => $user->id,
                'title' => 'Panduan Akademik Mahasiswa',
                'category' => 'Akademik',
                'semester' => 1,
                'file_path' => 'files/sample_guideline.pdf',
            ]);

            // Create actual dummy file in public storage so download works
            $storageDir = storage_path('app/public/files');
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            file_put_contents($storageDir . '/sample_guideline.pdf', '%PDF-1.4 [Dummy PDF Content for StudentHub AI]');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat data onboarding: ' . $e->getMessage());
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
