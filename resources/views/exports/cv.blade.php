<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: Arial, sans-serif; }
        body { margin: 0; padding: 20px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #003d99; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #003d99; font-size: 28px; }
        .header p { margin: 5px 0; color: #666; }
        .contact-info { text-align: center; font-size: 12px; color: #666; margin-bottom: 10px; }
        .section { margin-bottom: 25px; }
        .section h2 { color: #003d99; font-size: 16px; border-bottom: 2px solid #003d99; padding-bottom: 8px; margin-top: 0; }
        .section-content { margin-left: 10px; }
        .entry { margin-bottom: 12px; }
        .entry-title { font-weight: bold; color: #333; }
        .entry-subtitle { font-style: italic; color: #666; font-size: 12px; }
        .entry-description { color: #555; font-size: 12px; margin-top: 3px; }
        .skills-grid { columns: 2; column-gap: 30px; }
        .skill-item { margin-bottom: 8px; font-size: 12px; }
        .skill-name { font-weight: bold; }
        .skill-level { color: #666; font-size: 11px; }
        table { width: 100%; font-size: 12px; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f0f0f0; padding: 8px; text-align: left; font-weight: bold; border-bottom: 1px solid #ddd; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $user->name }}</h1>
        <p>{{ $profile->major ?? 'Mahasiswa' }} | {{ $profile->university ?? 'Universitas' }}</p>
    </div>

    <!-- Contact Info -->
    <div class="contact-info">
        📧 {{ $user->email }} | 📞 {{ $profile->phone ?? '-' }} | 🏫 Semester {{ $profile->semester ?? '-' }}
    </div>

    <!-- Bio/Professional Summary -->
    @if($profile && $profile->bio)
    <div class="section">
        <h2>RINGKASAN PROFESIONAL</h2>
        <div class="section-content">
            <p style="font-size: 12px; color: #555; margin: 0;">{{ $profile->bio }}</p>
        </div>
    </div>
    @endif

    <!-- Skills -->
    @if($skills->count() > 0)
    <div class="section">
        <h2>KEAHLIAN</h2>
        <div class="section-content">
            <div class="skills-grid">
                @foreach($skills as $skill)
                <div class="skill-item">
                    <span class="skill-name">{{ $skill->skill_name }}</span>
                    <span class="skill-level">({{ $skill->level }})</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Certificates -->
    @if($certificates->count() > 0)
    <div class="section">
        <h2>SERTIFIKAT & PENGHARGAAN</h2>
        <div class="section-content">
            @foreach($certificates as $cert)
            <div class="entry">
                <div class="entry-title">{{ $cert->title }}</div>
                <div class="entry-subtitle">{{ $cert->issuer }} • {{ $cert->issue_date->format('M Y') }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Projects -->
    @if($projects->count() > 0)
    <div class="section">
        <h2>PROYEK PILIHAN</h2>
        <div class="section-content">
            @foreach($projects as $project)
            <div class="entry">
                <div class="entry-title">{{ $project->project_name }}</div>
                <div class="entry-subtitle">{{ $project->tech_stack }}</div>
                <div class="entry-description">{{ $project->description }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Generated Date -->
    <div style="text-align: center; margin-top: 40px; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 15px;">
        <p>CV ini dibuat dari StudentHub AI • {{ now()->format('d M Y') }}</p>
    </div>
</body>
</html>
