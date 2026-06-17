# 🎓 StudentHub AI

Platform manajemen akademik berbasis web untuk mahasiswa, dilengkapi **AI Assistant** (Google Gemini) untuk mendukung proses belajar.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)
![SQLite](https://img.shields.io/badge/Database-SQLite-003B57?style=flat-square&logo=sqlite)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## Tentang

**StudentHub AI** adalah aplikasi web yang membantu mahasiswa mengelola kegiatan akademik secara terorganisir dalam satu platform — mulai dari jadwal kuliah, tugas, file materi, portofolio, hingga tanya jawab langsung dengan AI.

---

## Fitur

| # | Fitur | Deskripsi |
|---|-------|-----------|
| 1 | 📅 Jadwal Kuliah | Kelola mata kuliah, dosen, jam, dan ruangan |
| 2 | 📋 Tugas & Deadline | Lacak tugas dengan status Pending/Selesai |
| 3 | 📁 Repository File | Upload materi kuliah PDF/DOCX per semester |
| 4 | ⭐ Skills | Catat keahlian dengan level Beginner–Expert |
| 5 | 🏆 Sertifikat | Simpan sertifikat beserta file lampirannya |
| 6 | 💻 Proyek | Showcase proyek dengan tech stack & link GitHub |
| 7 | 🤖 AI Assistant | Tanya jawab langsung dengan Google Gemini AI |
| 8 | 📊 Dashboard | Ringkasan jadwal hari ini & statistik |
| 9 | 📄 Export PDF | Export CV dan portofolio ke PDF |
| 10 | 👤 Profil | Data diri, jurusan, semester, dan bio |

---

## Tech Stack

- **Backend** — Laravel 12, PHP 8.2+
- **Frontend** — Bootstrap 5.3, Bootstrap Icons, Poppins
- **Database** — SQLite (default) / MySQL
- **AI** — Google Gemini 2.5 Flash API
- **PDF** — barryvdh/laravel-dompdf
- **Auth** — Laravel Breeze

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/username/studenthub-ai.git
cd studenthub-ai

# 2. Install dependensi
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Buat database (SQLite)
# Linux/Mac:
touch database/database.sqlite
# Windows CMD:
# type nul > database\database.sqlite

# 5. Migrasi & storage
php artisan migrate
php artisan storage:link

# 6. Build frontend
npm run build

# 7. Jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`

---

## Konfigurasi AI (Gemini)

1. Buka [Google AI Studio](https://aistudio.google.com/app/apikey) → buat API key gratis
2. Isi di file `.env`:

```env
GEMINI_API_KEY=AIzaSy...api_key_kamu
```

3. Jalankan `php artisan config:clear`

> Tanpa API key, AI Assistant tetap berjalan menggunakan fallback responses untuk topik umum (OOP, Laravel, database, dll.)

---

## Struktur Folder

```
studenthub-ai/
├── app/
│   ├── Http/Controllers/   # Semua controller (CRUD + AI + Export)
│   ├── Models/             # Eloquent models
│   └── Policies/           # Authorization per resource
├── database/migrations/    # Skema database
├── resources/views/
│   ├── layouts/            # app.blade.php + guest.blade.php
│   ├── partials/           # Sidebar & navbar
│   ├── portfolio/          # Skills, certificates, projects
│   ├── ai-assistant/       # Chat AI views
│   ├── assignments/
│   ├── schedules/
│   ├── files/
│   └── welcome.blade.php   # Landing page
└── routes/
    ├── web.php
    └── auth.php
```

---

## Catatan Penting

- Jalankan `php artisan storage:link` agar upload file bisa diakses
- Setiap user hanya bisa melihat dan mengelola data miliknya sendiri (protected by Laravel Policies)
- CSRF token aktif di semua form

---

## Lisensi

MIT License — bebas digunakan dan dimodifikasi.

---

## Copyright

© 2025 **Muharomarrizki**. All rights reserved.

Dikembangkan sebagai project kuliah dengan menggunakan Laravel, Bootstrap 5, dan Google Gemini AI.
