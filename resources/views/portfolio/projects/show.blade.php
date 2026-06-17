@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-code-square"></i> Detail Proyek</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">{{ $project->project_name }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="text-muted small fw-semibold mb-1">Deskripsi</div>
                        <p class="mb-0">{{ $project->description }}</p>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-1">Tech Stack</div>
                        <span class="badge bg-secondary fs-6 fw-normal px-3 py-2">
                            <i class="bi bi-tools"></i> {{ $project->tech_stack }}
                        </span>
                    </div>

                    @if($project->github_link)
                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-1">GitHub</div>
                        <a href="{{ $project->github_link }}" target="_blank" class="text-decoration-none">
                            <i class="bi bi-github"></i> {{ $project->github_link }}
                        </a>
                    </div>
                    @endif

                    <div class="text-muted small pt-3 border-top">
                        <i class="bi bi-clock"></i> Dibuat: {{ $project->created_at->format('d M Y') }}
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Hapus proyek ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
