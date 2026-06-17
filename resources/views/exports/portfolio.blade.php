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
        .section { margin-bottom: 25px; page-break-inside: avoid; }
        .section h2 { color: #003d99; font-size: 16px; border-bottom: 2px solid #003d99; padding-bottom: 8px; margin-top: 0; }
        .section-content { margin-left: 10px; }
        .entry { margin-bottom: 12px; }
        .entry-title { font-weight: bold; color: #333; }
        .entry-subtitle { font-style: italic; color: #666; font-size: 12px; }
        table { width: 100%; font-size: 11px; border-collapse: collapse; margin: 10px 0; }
        th { background-color: #f0f0f0; padding: 8px; text-align: left; font-weight: bold; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        .badge { display: inline-block; padding: 3px 8px; margin: 2px; font-size: 10px; background-color: #e0e7ff; color: #3730a3; border-radius: 3px; }
        .status { display: inline-block; padding: 3px 8px; font-size: 10px; border-radius: 3px; }
        .pending { background-color: #fef3c7; color: #92400e; }
        .completed { background-color: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Portfolio Akademik</h1>
        <p>{{ $user->name }} • {{ $profile->major ?? 'Mahasiswa' }}</p>
    </div>

    <!-- Profile Summary -->
    <div class="section">
        <h2>INFORMASI PRIBADI</h2>
        <div class="section-content">
            <table>
                <tr>
                    <td style="width: 30%;"><strong>Nama</strong></td>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <td><strong>Universitas</strong></td>
                    <td>{{ $profile->university ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Program Studi</strong></td>
                    <td>{{ $profile->major ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Semester</strong></td>
                    <td>{{ $profile->semester ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Skills -->
    @if($skills->count() > 0)
    <div class="section">
        <h2>KEAHLIAN ({{ $skills->count() }})</h2>
        <div class="section-content">
            @foreach($skills as $skill)
            <span class="badge">{{ $skill->skill_name }} - {{ $skill->level }}</span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Certificates -->
    @if($certificates->count() > 0)
    <div class="section">
        <h2>SERTIFIKAT & PENGHARGAAN ({{ $certificates->count() }})</h2>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th>Sertifikat</th>
                        <th>Penerbit</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($certificates as $cert)
                    <tr>
                        <td>{{ $cert->title }}</td>
                        <td>{{ $cert->issuer }}</td>
                        <td>{{ $cert->issue_date->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Projects -->
    @if($projects->count() > 0)
    <div class="section">
        <h2>PROYEK ({{ $projects->count() }})</h2>
        <div class="section-content">
            @foreach($projects as $project)
            <div class="entry">
                <div class="entry-title">{{ $project->project_name }}</div>
                <div class="entry-subtitle">
                    Tech Stack: {{ $project->tech_stack }}
                </div>
                <p style="font-size: 11px; color: #555; margin: 3px 0;">
                    {{ $project->description }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Assignments Summary -->
    @if($assignments->count() > 0)
    <div class="section">
        <h2>RINGKASAN TUGAS AKADEMIK</h2>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments->take(10) as $assignment)
                    <tr>
                        <td>{{ Str::limit($assignment->title, 40) }}</td>
                        <td>{{ $assignment->deadline->format('d/m/Y') }}</td>
                        <td>
                            <span class="status {{ $assignment->status === 'Selesai' ? 'completed' : 'pending' }}">
                                {{ $assignment->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div style="text-align: center; margin-top: 40px; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 15px;">
        <p>Portfolio ini dibuat dari StudentHub AI • {{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>
