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
        table { width: 100%; font-size: 11px; border-collapse: collapse; margin: 10px 0; }
        th { background-color: #f0f0f0; padding: 8px; text-align: left; font-weight: bold; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        .stat-box { display: inline-block; margin: 5px 10px 5px 0; padding: 8px 12px; background-color: #f0f0f0; border-radius: 4px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Transkrip Akademik</h1>
        <p>{{ $user->name }} • {{ $profile->university ?? 'Universitas' }}</p>
    </div>

    <!-- Academic Info -->
    <div class="section">
        <h2>INFORMASI AKADEMIK</h2>
        <div class="section-content">
            <div class="stat-box"><strong>Semester:</strong> {{ $profile->semester ?? '-' }}</div>
            <div class="stat-box"><strong>Program Studi:</strong> {{ $profile->major ?? '-' }}</div>
        </div>
    </div>

    <!-- Schedules -->
    @if($schedules->count() > 0)
    <div class="section">
        <h2>JADWAL KULIAH TERDAFTAR ({{ $schedules->count() }})</h2>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules->sortBy('day') as $schedule)
                    <tr>
                        <td>{{ $schedule->course_name }}</td>
                        <td>{{ $schedule->lecturer }}</td>
                        <td style="text-transform: capitalize;">{{ $schedule->day }}</td>
                        <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                        <td>{{ $schedule->room }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Assignments Summary -->
    @if($assignments->count() > 0)
    <div class="section">
        <h2>DAFTAR TUGAS & DEADLINE</h2>
        <div class="section-content">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Tugas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Hari Tersisa</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($assignments as $assignment)
                    <tr>
                        <td style="text-align: center;">{{ $no++ }}</td>
                        <td>{{ $assignment->title }}</td>
                        <td>{{ $assignment->deadline->format('d/m/Y') }}</td>
                        <td>
                            @if($assignment->status === 'Selesai')
                                <span style="color: green; font-weight: bold;">✓ Selesai</span>
                            @else
                                <span style="color: orange; font-weight: bold;">⏳ Pending</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($assignment->deadline->isFuture())
                                {{ $assignment->deadline->diffInDays(now()) }} hari
                            @else
                                Terlewat
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Statistics -->
    <div class="section">
        <h2>STATISTIK</h2>
        <div class="section-content">
            @php
                $totalAssignments = $assignments->count();
                $completedAssignments = $assignments->where('status', 'Selesai')->count();
                $pendingAssignments = $totalAssignments - $completedAssignments;
                $completionRate = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100, 1) : 0;
            @endphp
            <div class="stat-box"><strong>Total Tugas:</strong> {{ $totalAssignments }}</div>
            <div class="stat-box"><strong>Tugas Selesai:</strong> {{ $completedAssignments }}</div>
            <div class="stat-box"><strong>Tugas Pending:</strong> {{ $pendingAssignments }}</div>
            <div class="stat-box"><strong>Tingkat Penyelesaian:</strong> {{ $completionRate }}%</div>
        </div>
    </div>

    <!-- Footer -->
    <div style="text-align: center; margin-top: 40px; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 15px;">
        <p>Transkrip ini dibuat dari StudentHub AI • {{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>
