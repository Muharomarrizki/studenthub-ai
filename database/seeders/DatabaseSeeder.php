<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Create test user
        $user = User::factory()->create([
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@example.com',
        ]);

        // Create profile
        \App\Models\Profile::create([
            'user_id' => $user->id,
            'bio' => 'Saya adalah mahasiswa yang bersemangat belajar programming',
            'phone' => '08123456789',
            'university' => 'Universitas Negeri Indonesia',
            'major' => 'Teknik Informatika',
            'semester' => 6,
        ]);

        // Create schedules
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

        // Create assignments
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

        // Create skills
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

        // Create certificates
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

        // Create projects
        \App\Models\Project::create([
            'user_id' => $user->id,
            'project_name' => 'StudentHub AI',
            'description' => 'Platform manajemen akademik dengan AI Assistant yang terintegrasi untuk membantu mahasiswa dalam pembelajaran',
            'tech_stack' => 'Laravel 11, Tailwind CSS, MySQL, JavaScript',
            'github_link' => 'https://github.com/example/studenthub-ai',
        ]);

        \App\Models\Project::create([
            'user_id' => $user->id,
            'project_name' => 'E-Commerce Store',
            'description' => 'Toko online dengan sistem pembayaran dan inventory management',
            'tech_stack' => 'Laravel, Vue.js, Stripe API, PostgreSQL',
            'github_link' => 'https://github.com/example/ecommerce-store',
        ]);

        // Create chat messages
        \App\Models\Chat::create([
            'user_id' => $user->id,
            'question' => 'Bagaimana cara membuat relasi many-to-many di Laravel?',
            'answer' => 'Anda dapat membuat relasi many-to-many dengan menggunakan method belongsToMany() di model. Pastikan Anda memiliki tabel pivot yang menghubungkan kedua tabel. Contoh: $user->belongsToMany(Role::class)->attach($roleId)',
        ]);

        \App\Models\Chat::create([
            'user_id' => $user->id,
            'question' => 'Apa itu middleware di Laravel?',
            'answer' => 'Middleware adalah filter HTTP yang memproses request sebelum masuk ke aplikasi. Middleware dapat digunakan untuk authentication, CORS handling, dan lain-lain. Anda dapat membuat middleware dengan command: php artisan make:middleware NamaMiddleware',
        ]);
    }
}
