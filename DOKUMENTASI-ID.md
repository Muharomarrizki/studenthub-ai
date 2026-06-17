# StudentHub AI - Platform Manajemen Akademik

StudentHub AI adalah platform komprehensif untuk mahasiswa yang menggabungkan manajemen jadwal kuliah, tugas, repository file, portofolio digital, dan AI Assistant dalam satu aplikasi terpadu.

## 🌟 Fitur Utama

### 1. **Dashboard**
   - Ringkasan statistik akademik (Total Tugas, Tugas Pending, Tugas Selesai, Total File)
   - Jadwal kuliah hari ini
   - Tampilan cepat portofolio

### 2. **Jadwal Kuliah (Akademik)**
   - Kelola jadwal kuliah per semester
   - Informasi: Nama Mata Kuliah, Dosen, Hari, Jam, Ruangan
   - View jadwal dalam format list

### 3. **Manajemen Tugas**
   - CRUD lengkap untuk tugas/assignment
   - Tracking deadline dengan status (Pending/Selesai)
   - Filter dan sortir berdasarkan deadline
   - Daftar tugas yang akan datang

### 4. **Repository File**
   - Upload dan kelola file akademik (PDF, DOCX)
   - Kategorisasi file berdasar semester (1-8)
   - Ukuran maksimal file: 10MB
   - Download file dengan mudah

### 5. **Portofolio Digital**
   - **Skills**: Kelola keahlian dengan level (Beginner, Intermediate, Advanced, Expert)
   - **Sertifikat & Penghargaan**: Simpan sertifikat dengan tanggal dan penerbit
   - **Proyek**: Showcase proyek dengan tech stack dan link GitHub
   - **Export PDF**: 
     - Export CV profesional
     - Export Portfolio lengkap
     - Export Transkrip akademik

### 6. **AI Assistant**
   - Fitur chatbot untuk menjawab pertanyaan akademik
   - Riwayat percakapan tersimpan
   - Siap integrasi dengan OpenAI/Gemini API

### 7. **Profil User**
   - Edit informasi pribadi
   - Update biodata lengkap (Universitas, Program Studi, Semester)
   - Ubah password
   - Hapus akun (irreversible)

## 📋 Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Frontend**: Blade Template, Tailwind CSS
- **Database**: MySQL
- **Authentication**: Breeze Authentication
- **Icons**: Font Awesome 6.4.0
- **Export**: Barryvdh/Laravel-DomPDF

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & NPM

### Langkah-langkah

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd studenthub-ai
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Edit file `.env`:
   ```
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=studenthub_ai
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migration & Seeding**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Setup Storage Link**
   ```bash
   php artisan storage:link
   ```

7. **Run Development Server**
   ```bash
   php artisan serve
   ```

   Akses aplikasi di: `http://localhost:8000`

## 🔐 Login Kredensial (Test Data)

Email: `mahasiswa@example.com`
Password: `password`

## 📁 Struktur Database

### Users
- id (PK)
- name
- email
- email_verified_at
- password
- remember_token
- created_at
- updated_at

### Profiles
- id (PK)
- user_id (FK)
- bio
- phone
- university
- major
- semester
- created_at
- updated_at

### Schedules
- id (PK)
- user_id (FK)
- course_name
- lecturer
- day (enum: senin, selasa, rabu, kamis, jumat, sabtu)
- start_time
- end_time
- room
- created_at
- updated_at

### Assignments
- id (PK)
- user_id (FK)
- title
- description
- deadline
- status (enum: Pending, Selesai)
- created_at
- updated_at

### FileRepositories
- id (PK)
- user_id (FK)
- title
- file_path
- category
- semester (1-8)
- created_at
- updated_at

### Skills
- id (PK)
- user_id (FK)
- skill_name
- level (enum: Beginner, Intermediate, Advanced, Expert)
- created_at
- updated_at

### Certificates
- id (PK)
- user_id (FK)
- title
- issuer
- issue_date
- file_path (optional)
- created_at
- updated_at

### Projects
- id (PK)
- user_id (FK)
- project_name
- description
- tech_stack
- github_link (optional)
- created_at
- updated_at

### Chats
- id (PK)
- user_id (FK)
- question
- answer
- created_at
- updated_at

## 🔑 Fitur Keamanan

- **Authentication**: Breeze Authentication dengan email verification
- **Authorization**: Policy-based dengan Gate untuk akses data user
- **CSRF Protection**: Middleware CSRF otomatis
- **Input Validation**: Request class dengan validasi ketat
- **File Upload Security**: Validasi tipe dan ukuran file

## 📚 API Routes

### Public Routes
- `GET /` - Welcome page
- `GET /register` - Register form
- `POST /register` - Submit register
- `GET /login` - Login form
- `POST /login` - Submit login

### Protected Routes (Authenticated)
- `GET /dashboard` - Dashboard
- `GET /portfolio` - Portfolio overview
- `GET /export/cv` - Export CV PDF
- `GET /export/portfolio` - Export Portfolio PDF
- `GET /export/transcript` - Export Transkrip PDF

### Resource Routes (CRUD)
- `/schedules` - Jadwal Kuliah
- `/assignments` - Tugas
- `/files` - Repository File
- `/skills` - Portfolio Skills
- `/certificates` - Sertifikat
- `/projects` - Proyek
- `/chats` - AI Assistant

## 🎯 Cara Penggunaan

### 1. Dashboard
Setelah login, Anda akan melihat dashboard dengan:
- 4 kartu statistik utama
- Jadwal kuliah hari ini
- Quick links ke fitur lain

### 2. Kelola Jadwal
1. Navigasi ke "Jadwal Kuliah"
2. Klik "Tambah Jadwal"
3. Isi informasi: Nama Kuliah, Dosen, Hari, Jam, Ruangan
4. Klik "Simpan"

### 3. Manajemen Tugas
1. Ke "Tugas"
2. "Tambah Tugas" untuk membuat tugas baru
3. Set deadline dan track status penyelesaian
4. Tandai tugas sebagai "Selesai" setelah dikerjakan

### 4. Upload File
1. Ke "Repository File"
2. "Upload File" baru
3. Pilih file (PDF/DOCX, max 10MB)
4. Set kategori dan semester
5. File tersimpan dan bisa diunduh kapan saja

### 5. Kelola Portofolio
#### Skills:
1. Navigasi ke Portfolio → Skills
2. Tambah skill baru dengan level keahlian
3. Edit atau hapus skill sesuai kebutuhan

#### Sertifikat:
1. Portfolio → Sertifikat
2. Tambah sertifikat yang dimiliki
3. Upload file sertifikat (optional)

#### Proyek:
1. Portfolio → Projects
2. Showcase proyek dengan tech stack
3. Link ke repository GitHub

#### Export:
1. Buka Portfolio
2. Klik "Export CV/Portfolio/Transkrip"
3. File PDF langsung ter-download

### 6. AI Assistant
1. Navigasi ke "AI Assistant"
2. Ketik pertanyaan Anda
3. AI akan memberikan respons
4. Riwayat percakapan tersimpan

### 7. Kelola Profil
1. Navigasi ke "Profil"
2. Edit informasi pribadi
3. Update biodata akademik
4. Ubah password jika diperlukan

## 🔧 Customization

### Menambah Custom Policy
1. Buat file baru di `app/Policies/`
2. Daftarkan di `AppServiceProvider::boot()`

### Menambah Custom Validation
1. Buat Form Request di `app/Http/Requests/`
2. Gunakan di controller method

### Mengubah Warna Tema
Edit `resources/views/layouts/app.blade.php` untuk mengubah Tailwind color classes

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL running
- Cek file `.env` database configuration
- Run: `php artisan migrate:fresh --seed`

### Storage Link Error
- Run: `php artisan storage:link`

### File Upload Failed
- Check storage permissions: `chmod -R 775 storage/ bootstrap/cache`
- Pastikan file size tidak melebihi 10MB

### PDF Export Tidak Bekerja
- Install PDF extension: `composer require barryvdh/laravel-dompdf`

## 📞 Support & Kontribusi

Untuk laporan bug atau request fitur, silakan buat issue di repository.

## 📄 Lisensi

MIT License - Bebas digunakan untuk keperluan pendidikan dan komersial.

---

**Dibuat dengan ❤️ untuk mahasiswa Indonesia**
