@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-person-badge"></i> Portofolio Saya</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('export.cv') }}" class="btn btn-outline-secondary">
                <i class="bi bi-file-earmark-pdf"></i> Export CV
            </a>
            <a href="{{ route('export.portfolio') }}" class="btn btn-outline-primary">
                <i class="bi bi-download"></i> Export Portfolio
            </a>
        </div>
    </div>

    {{-- Profile Card --}}
    @if($profile)
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center gap-4">
            @if($profile->photo)
                <img src="{{ asset('storage/' . $profile->photo) }}"
                     class="rounded-circle border"
                     style="width:80px;height:80px;object-fit:cover;"
                     alt="Foto Profil">
            @else
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:80px;height:80px;font-size:1.8rem;">
                    {{ strtoupper(substr($profile->full_name ?? auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h4 class="mb-1 fw-bold">{{ $profile->full_name ?? auth()->user()->name }}</h4>
                @if($profile->major)
                    <p class="mb-0 text-muted"><i class="bi bi-mortarboard"></i> {{ $profile->major }}
                        @if($profile->university) — {{ $profile->university }}@endif
                    </p>
                @endif
                @if($profile->npm)
                    <p class="mb-0 text-muted small"><i class="bi bi-card-text"></i> NPM: {{ $profile->npm }}
                        @if($profile->semester) &nbsp;|&nbsp; Semester {{ $profile->semester }}@endif
                    </p>
                @endif
                @if($profile->bio)
                    <p class="mb-0 mt-1 text-secondary small">{{ $profile->bio }}</p>
                @endif
            </div>
            <div class="ms-auto">
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <span>Profil belum diisi. <a href="{{ route('profile.edit') }}">Lengkapi profilmu</a> agar portofolio lebih menarik.</span>
    </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-center border-0 bg-primary bg-opacity-10">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-primary">{{ count($skills) }}</div>
                    <div class="text-muted small">Skills</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center border-0 bg-success bg-opacity-10">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-success">{{ count($certificates) }}</div>
                    <div class="text-muted small">Sertifikat</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center border-0 bg-warning bg-opacity-10">
                <div class="card-body py-3">
                    <div class="fs-1 fw-bold text-warning">{{ count($projects) }}</div>
                    <div class="text-muted small">Proyek</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Skills Section --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-star-fill text-warning"></i> Skills</h5>
            <a href="{{ route('skills.index') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil-square"></i> Kelola Skills
            </a>
        </div>
        <div class="card-body">
            @if($skills->isEmpty())
                <p class="text-muted text-center py-3">Belum ada skill. <a href="{{ route('skills.create') }}">Tambah skill sekarang</a>.</p>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                        <span class="badge fs-6 fw-normal px-3 py-2
                            @if($skill->level === 'Beginner') bg-info text-dark
                            @elseif($skill->level === 'Intermediate') bg-warning text-dark
                            @elseif($skill->level === 'Advanced') bg-primary
                            @else bg-success
                            @endif">
                            {{ $skill->skill_name }}
                            <span class="ms-1 opacity-75 small">· {{ $skill->level }}</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Certificates Section --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-award-fill text-success"></i> Sertifikat</h5>
            <a href="{{ route('certificates.index') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil-square"></i> Kelola Sertifikat
            </a>
        </div>
        <div class="card-body">
            @if($certificates->isEmpty())
                <p class="text-muted text-center py-3">Belum ada sertifikat. <a href="{{ route('certificates.create') }}">Tambah sertifikat sekarang</a>.</p>
            @else
                <div class="row g-3">
                    @foreach($certificates as $cert)
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <div class="fw-semibold">{{ $cert->title }}</div>
                                <div class="text-muted small mt-1">
                                    <i class="bi bi-building"></i> {{ $cert->issuer }}
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar"></i> {{ $cert->issue_date->format('d M Y') }}
                                </div>
                                @if($cert->file_path)
                                    <a href="{{ asset('storage/' . $cert->file_path) }}" download
                                       class="btn btn-sm btn-outline-success mt-auto mt-2">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Projects Section --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-code-square text-primary"></i> Proyek</h5>
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil-square"></i> Kelola Proyek
            </a>
        </div>
        <div class="card-body">
            @if($projects->isEmpty())
                <p class="text-muted text-center py-3">Belum ada proyek. <a href="{{ route('projects.create') }}">Tambah proyek sekarang</a>.</p>
            @else
                <div class="row g-3">
                    @foreach($projects as $project)
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-semibold mb-1">{{ $project->project_name }}</h6>
                                <p class="text-muted small mb-2">{{ $project->description }}</p>
                                <div class="mb-1">
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-tools"></i> {{ $project->tech_stack }}
                                    </span>
                                </div>
                                @if($project->github_link)
                                    <a href="{{ $project->github_link }}" target="_blank" class="text-decoration-none small">
                                        <i class="bi bi-github"></i> GitHub Repository
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
