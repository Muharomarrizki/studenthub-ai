@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-code-square"></i> Proyek</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('portfolio.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Portofolio
            </a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Proyek
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($projects->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-folder2-open text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada proyek</h5>
                <a href="{{ route('projects.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg"></i> Tambah Proyek
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($projects as $project)
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">{{ $project->project_name }}</h5>
                            <p class="card-text text-muted">{{ $project->description }}</p>
                            <div class="mb-2">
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
                        <div class="card-footer bg-transparent d-flex gap-2">
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                        onclick="return confirm('Hapus proyek ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
