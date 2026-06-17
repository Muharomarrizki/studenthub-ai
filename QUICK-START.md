# Quick Start Guide - StudentHub AI

## 🚀 5 Menit Setup

### 1. Environment Setup
```bash
cd "d:\KULIAH\PROJECT CODING\studenthub-ai"

# Copy environment file
copy .env.example .env

# Generate app key
php artisan key:generate

# Update .env dengan database config
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=studenthub_ai
# DB_USERNAME=root
# DB_PASSWORD=
```

### 2. Database Setup
```bash
# Create database
php artisan migrate

# Seed test data
php artisan db:seed

# Create storage link
php artisan storage:link
```

### 3. Build Assets
```bash
npm install
npm run build
```

### 4. Run Server
```bash
php artisan serve
```

Browser: `http://localhost:8000`

---

## 🔐 Test Credentials

```
Email:    mahasiswa@example.com
Password: password
```

---

## 📱 Main Features

### Dashboard
- Real-time statistics
- Today's schedules
- Quick access to all modules

### Jadwal Kuliah
```
Buat, Edit, Hapus, dan Lihat jadwal kuliah Anda
```

### Manajemen Tugas
```
Track deadline, status, dan deskripsi tugas
Status: Pending / Selesai
```

### File Repository
```
Upload PDF/DOCX files (max 10MB)
Organized by semester
```

### Portfolio
- **Skills**: Manage expertise levels
- **Certificates**: Save achievements
- **Projects**: Showcase your work
- **Export PDF**: CV, Portfolio, Transcript

### AI Assistant
```
Ask questions, get answers
Conversation history saved
```

### Profile Management
```
Edit personal info
Change password
Delete account
```

---

## 🗂️ File Structure

```
studenthub-ai/
├── app/
│   ├── Http/
│   │   ├── Controllers/     (10 files)
│   │   └── Requests/        (1 file)
│   ├── Models/              (9 files)
│   ├── Policies/            (6 files)
│   └── Providers/
├── routes/
│   └── web.php              (All routes configured)
├── resources/
│   ├── views/
│   │   ├── layouts/         (Main layout)
│   │   ├── schedules/       (4 views)
│   │   ├── assignments/     (4 views)
│   │   ├── files/           (4 views)
│   │   ├── portfolio/       (13 views)
│   │   ├── ai-assistant/    (4 views)
│   │   ├── exports/         (3 views)
│   │   └── profile/         (4 views)
│   ├── css/
│   └── js/
├── database/
│   ├── migrations/          (8 files)
│   └── seeders/
├── public/
│   ├── storage/             (Linked)
│   └── build/               (Vite assets)
└── storage/
    └── app/public/          (File uploads)
```

---

## 🔧 Common Commands

```bash
# Migration
php artisan migrate
php artisan migrate:fresh
php artisan migrate:fresh --seed

# Seeding
php artisan db:seed

# Cache
php artisan cache:clear
php artisan config:cache

# Storage
php artisan storage:link

# Serve
php artisan serve --port=8001

# Tinker
php artisan tinker

# Routes
php artisan route:list
```

---

## ✅ Verification Checklist

After setup, verify:

- [ ] Can login with `mahasiswa@example.com` / `password`
- [ ] Dashboard shows 4 stats + schedules
- [ ] Can create schedule
- [ ] Can create assignment with deadline
- [ ] Can upload file (PDF/DOCX)
- [ ] Can add skills/certificates/projects
- [ ] Can export CV/Portfolio/Transcript as PDF
- [ ] Can send message to AI Assistant
- [ ] Can edit profile
- [ ] Can change password

---

## 🐛 Troubleshooting

### Database Error
```bash
# Fresh start
php artisan migrate:fresh --seed
php artisan cache:clear
```

### Assets Not Loading
```bash
npm run build
```

### Storage Permission Error
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### File Upload Failed
- Check max file size (10MB)
- Verify file type (PDF/DOCX only)
- Check storage permissions

### PDF Export Not Working
```bash
composer require barryvdh/laravel-dompdf
```

---

## 📚 Documentation Files

1. **DOKUMENTASI-ID.md** - Complete Indonesian documentation
2. **IMPLEMENTATION-CHECKLIST.md** - All implemented features
3. **README.md** - Laravel default + StudentHub info

---

## 🎯 Next Steps

1. Customize styling (colors, fonts)
2. Integrate AI API (OpenAI/Gemini)
3. Add email notifications
4. Setup scheduled tasks
5. Deploy to production

---

**Happy coding! 🚀**
