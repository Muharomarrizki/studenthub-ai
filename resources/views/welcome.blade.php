<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentHub AI — Platform Akademik Mahasiswa</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body { background: #f5f7fb; overflow-x: hidden; }

        /* ── Navbar ── */
        .navbar-landing {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,.06);
            padding: 14px 0;
        }
        .navbar-brand-text {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1a1a2e;
        }

        /* ── Hero ── */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(78,205,196,0.15) 0%, transparent 70%);
            top: -100px; right: -100px;
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(116,185,255,0.12) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            border-radius: 50%;
        }
        .hero-badge {
            display: inline-block;
            background: rgba(78,205,196,0.15);
            border: 1px solid rgba(78,205,196,0.3);
            color: #4ecdc4;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }
        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 20px;
        }
        .hero h1 span {
            background: linear-gradient(135deg, #4ecdc4, #74b9ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            color: rgba(255,255,255,0.75);
            font-size: 1.1rem;
            line-height: 1.7;
            max-width: 540px;
        }
        .btn-hero-primary {
            background: linear-gradient(135deg, #4ecdc4, #44a0d1);
            border: none;
            color: #fff;
            padding: 14px 36px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(78,205,196,0.35);
        }
        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(78,205,196,0.5);
            color: #fff;
        }
        .btn-hero-outline {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.3);
            color: #fff;
            padding: 13px 32px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .3s;
            display: inline-block;
        }
        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.6);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ── Floating cards in hero ── */
        .hero-visual {
            position: relative;
            z-index: 2;
        }
        .float-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            padding: 20px 24px;
            color: #fff;
            margin-bottom: 16px;
            animation: floatUp 3s ease-in-out infinite alternate;
        }
        .float-card:nth-child(2) { animation-delay: 1s; margin-left: 30px; }
        .float-card:nth-child(3) { animation-delay: 0.5s; }
        @keyframes floatUp {
            from { transform: translateY(0); }
            to   { transform: translateY(-8px); }
        }
        .float-card-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        /* ── Features section ── */
        .section-title {
            font-size: clamp(1.6rem, 3.5vw, 2.2rem);
            font-weight: 700;
            color: #1a1a2e;
        }
        .feature-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,.06);
            border-radius: 20px;
            padding: 32px 28px;
            height: 100%;
            transition: all .3s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            border-radius: 4px 0 0 4px;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,.08);
            border-color: transparent;
        }
        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 18px;
        }
        .feature-card h5 { font-weight: 700; color: #1a1a2e; margin-bottom: 10px; }
        .feature-card p  { color: #6b7280; font-size: 0.92rem; line-height: 1.65; margin: 0; }

        /* Color variants */
        .fc-blue   .feature-icon { background: #eff6ff; color: #3b82f6; }
        .fc-blue::before          { background: #3b82f6; }
        .fc-teal   .feature-icon { background: #f0fdfa; color: #14b8a6; }
        .fc-teal::before          { background: #14b8a6; }
        .fc-purple .feature-icon { background: #faf5ff; color: #a855f7; }
        .fc-purple::before        { background: #a855f7; }
        .fc-orange .feature-icon { background: #fff7ed; color: #f97316; }
        .fc-orange::before        { background: #f97316; }
        .fc-green  .feature-icon { background: #f0fdf4; color: #22c55e; }
        .fc-green::before         { background: #22c55e; }
        .fc-red    .feature-icon { background: #fef2f2; color: #ef4444; }
        .fc-red::before           { background: #ef4444; }

        /* ── Stats ── */
        .stats-section {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            padding: 70px 0;
        }
        .stat-item { text-align: center; padding: 20px; }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #4ecdc4;
            line-height: 1;
        }
        .stat-label { color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-top: 6px; }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -200px; right: -100px;
        }

        /* ── Footer ── */
        .footer { background: #1a1a2e; padding: 40px 0 20px; }
        .footer-text { color: rgba(255,255,255,0.5); font-size: 0.85rem; }

        /* ── Auth card (modal style) ── */
        .auth-modal-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center; justify-content: center;
        }
        .auth-modal-backdrop.active { display: flex; }
        .auth-modal {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 440px;
            margin: 20px;
            position: relative;
            animation: slideInUp .3s ease;
        }
        @keyframes slideInUp {
            from { transform: translateY(30px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }
        .auth-close {
            position: absolute; top: 16px; right: 20px;
            background: none; border: none;
            font-size: 1.4rem; color: #9ca3af; cursor: pointer;
            line-height: 1;
        }
        .auth-close:hover { color: #374151; }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════════
     NAVBAR
═══════════════════════════════════════ --}}
<nav class="navbar navbar-landing fixed-top">
    <div class="container">
        <a class="navbar-brand-text text-decoration-none d-flex align-items-center gap-2" href="/">
            <span style="font-size:1.5rem;">🎓</span> StudentHub AI
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm px-4 rounded-pill fw-500">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-dark btn-sm px-4 rounded-pill fw-500">
                <i class="bi bi-person-plus me-1"></i> Daftar
            </a>
        </div>
    </div>
</nav>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="hero" style="padding-top:80px;">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-stars me-1"></i> Platform Akademik Berbasis AI
                </div>
                <h1>
                    Kelola Akademikmu<br>
                    Lebih <span>Cerdas & Terorganisir</span>
                </h1>
                <p class="mb-4">
                    StudentHub AI membantu kamu mengelola jadwal kuliah, tugas, portofolio, hingga berinteraksi langsung dengan AI untuk belajar lebih efektif — semua dalam satu platform.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn-hero-primary">
                        <i class="bi bi-rocket-takeoff me-2"></i> Mulai Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-outline">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Sudah punya akun?
                    </a>
                </div>
            </div>

            <div class="col-lg-6 hero-visual d-none d-lg-block">
                <div class="float-card">
                    <div class="float-card-icon" style="background:rgba(78,205,196,.2);">
                        <i class="bi bi-robot" style="color:#4ecdc4;"></i>
                    </div>
                    <div class="fw-semibold" style="font-size:.9rem;">AI Assistant</div>
                    <div style="color:rgba(255,255,255,.6);font-size:.8rem;margin-top:2px;">
                        Jelaskan konsep OOP dengan bahasa mudah...
                    </div>
                    <div style="margin-top:10px;background:rgba(78,205,196,.15);border-radius:8px;padding:8px 12px;font-size:.78rem;color:rgba(255,255,255,.8);">
                        ✨ OOP (Object-Oriented Programming) adalah...
                    </div>
                </div>

                <div class="float-card">
                    <div class="d-flex gap-3">
                        <div class="float-card-icon" style="background:rgba(116,185,255,.2);">
                            <i class="bi bi-calendar-check" style="color:#74b9ff;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem;">Jadwal Hari Ini</div>
                            <div style="color:rgba(255,255,255,.6);font-size:.78rem;margin-top:4px;">
                                <div>📚 Algoritma — 08:00–10:00 · Lab A</div>
                                <div>💡 Basis Data — 13:00–15:00 · Ruang 3</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="float-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="float-card-icon" style="background:rgba(253,150,68,.2);">
                            <i class="bi bi-journal-text" style="color:#fd9644;"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem;">Tugas Mendekati Deadline</div>
                            <div style="color:rgba(255,255,255,.6);font-size:.78rem;">Laporan Praktikum · <span style="color:#fd9644;">2 hari lagi</span></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     STATS
═══════════════════════════════════════ --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-0 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">6+</div>
                    <div class="stat-label">Fitur Lengkap</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">AI</div>
                    <div class="stat-label">Powered by Gemini</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Gratis Digunakan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Data Tersimpan</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FEATURES
═══════════════════════════════════════ --}}
<section class="py-5" id="fitur" style="padding: 90px 0 !important;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill mb-3 d-inline-block">
                Semua yang Kamu Butuhkan
            </span>
            <h2 class="section-title">Fitur Lengkap untuk Mahasiswa</h2>
            <p class="text-muted" style="max-width:520px;margin:0 auto;font-size:.95rem;">
                Dari manajemen jadwal sampai AI assistant, StudentHub AI punya semua alat yang kamu butuhkan untuk sukses di kampus.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-blue">
                    <div class="feature-icon"><i class="bi bi-calendar-week"></i></div>
                    <h5>Jadwal Kuliah</h5>
                    <p>Atur semua mata kuliah, dosen, jam, dan ruangan kelas dalam satu tampilan yang bersih dan mudah dibaca.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-orange">
                    <div class="feature-icon"><i class="bi bi-journal-text"></i></div>
                    <h5>Tugas & Deadline</h5>
                    <p>Lacak semua tugas kuliah dengan deadline-nya. Tandai selesai dan tidak pernah lagi ketinggalan pengumpulan.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-teal">
                    <div class="feature-icon"><i class="bi bi-folder2-open"></i></div>
                    <h5>Repository File</h5>
                    <p>Upload dan kelola materi kuliah, modul, dan dokumen akademik per semester agar mudah ditemukan kapan saja.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-purple">
                    <div class="feature-icon"><i class="bi bi-person-badge"></i></div>
                    <h5>Portofolio Digital</h5>
                    <p>Dokumentasikan skills, sertifikat, dan proyek-proyekmu. Export sebagai CV atau portofolio profesional kapan saja.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-green">
                    <div class="feature-icon"><i class="bi bi-robot"></i></div>
                    <h5>AI Assistant</h5>
                    <p>Tanya langsung ke Gemini AI — jelaskan materi, buat soal latihan, ringkas teks, atau bantu debug kode programmu.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card fc-red">
                    <div class="feature-icon"><i class="bi bi-download"></i></div>
                    <h5>Export PDF</h5>
                    <p>Cetak CV, transkrip nilai, atau portofolio langsung ke PDF dengan satu klik. Siap dibagikan ke rekruter atau dosen.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     HOW IT WORKS
═══════════════════════════════════════ --}}
<section style="background:#fff; padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Mulai dalam 3 Langkah</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center text-white fw-bold mb-3"
                     style="width:60px;height:60px;font-size:1.3rem;">1</div>
                <h5 class="fw-bold">Daftar Akun</h5>
                <p class="text-muted small">Buat akun gratis dengan email dan passwordmu. Tidak perlu kartu kredit.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center text-white fw-bold mb-3"
                     style="width:60px;height:60px;font-size:1.3rem;">2</div>
                <h5 class="fw-bold">Lengkapi Profil</h5>
                <p class="text-muted small">Isi jurusan, semester, dan informasi akademikmu untuk pengalaman yang lebih personal.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center text-white fw-bold mb-3"
                     style="width:60px;height:60px;font-size:1.3rem;">3</div>
                <h5 class="fw-bold">Mulai Produktif</h5>
                <p class="text-muted small">Tambahkan jadwal, tugas, dan mulai gunakan AI assistant untuk belajar lebih efektif.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ --}}
<section class="cta-section">
    <div class="container text-center position-relative" style="z-index:2;">
        <h2 class="text-white fw-bold mb-3" style="font-size:clamp(1.8rem,4vw,2.5rem);">
            Siap Meningkatkan Produktivitas Akademikmu?
        </h2>
        <p class="text-white mb-5" style="opacity:.8;font-size:1.05rem;max-width:480px;margin:0 auto 36px;">
            Bergabunglah dan rasakan perbedaan belajar dengan bantuan AI yang cerdas.
        </p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold" style="color:#667eea;">
                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang — Gratis
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Akun
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FOOTER
═══════════════════════════════════════ --}}
<footer class="footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span style="font-size:1.3rem;">🎓</span>
                    <span class="text-white fw-bold">StudentHub AI</span>
                </div>
                <p class="footer-text mb-0">Platform manajemen akademik & AI assistant untuk mahasiswa Indonesia.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex gap-3 justify-content-md-end">
                    <a href="{{ route('login') }}" class="footer-text text-decoration-none">Login</a>
                    <a href="{{ route('register') }}" class="footer-text text-decoration-none">Daftar</a>
                </div>
                <p class="footer-text mt-2 mb-0">© {{ date('Y') }} StudentHub AI. Dibuat dengan ❤️ untuk mahasiswa.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
