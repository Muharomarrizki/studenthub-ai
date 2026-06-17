@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-4"><i class="bi bi-grid"></i> Dashboard</h2>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 bg-primary bg-opacity-10 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i class="bi bi-journal-text text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Tugas</div>
                        <div class="fs-3 fw-bold text-primary">{{ $totalTasks }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 bg-warning bg-opacity-10 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i class="bi bi-hourglass-split text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Tugas Pending</div>
                        <div class="fs-3 fw-bold text-warning">{{ $pendingTasks }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 bg-success bg-opacity-10 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-25 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Tugas Selesai</div>
                        <div class="fs-3 fw-bold text-success">{{ $completedTasks }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 bg-info bg-opacity-10 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i class="bi bi-folder text-info fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total File</div>
                        <div class="fs-3 fw-bold text-info">{{ $totalFiles }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Today's Schedule --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-calendar-check text-primary"></i> Jadwal Hari Ini</h5>
                    <a href="{{ route('schedules.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($todaySchedules->isEmpty())
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x text-muted" style="font-size:2.5rem;"></i>
                            <p class="text-muted mt-2">Tidak ada jadwal hari ini</p>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($todaySchedules as $schedule)
                                <div class="border-start border-4 border-primary ps-3 py-1">
                                    <div class="fw-semibold">{{ $schedule->course_name }}</div>
                                    <div class="text-muted small">
                                        <i class="bi bi-person"></i> {{ $schedule->lecturer }}
                                        &nbsp;|&nbsp;
                                        <i class="bi bi-clock"></i> {{ $schedule->start_time }} – {{ $schedule->end_time }}
                                        &nbsp;|&nbsp;
                                        <i class="bi bi-geo-alt"></i> {{ $schedule->room }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Portfolio Stats --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-person-badge text-success"></i> Portofolio</h5>
                    <a href="{{ route('portfolio.index') }}" class="btn btn-sm btn-outline-success">Lihat</a>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted"><i class="bi bi-star text-warning"></i> Skills</span>
                        <span class="fw-bold fs-5">{{ $totalSkills }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted"><i class="bi bi-award text-success"></i> Sertifikat</span>
                        <span class="fw-bold fs-5">{{ $totalCertificates }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-code-square text-primary"></i> Proyek</span>
                        <span class="fw-bold fs-5">{{ $totalProjects }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
