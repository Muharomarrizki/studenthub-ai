@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-plus-circle"></i> Tambah Proyek</h2>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="project_name" class="form-label fw-semibold">Nama Proyek</label>
                            <input type="text" name="project_name" id="project_name"
                                   value="{{ old('project_name') }}"
                                   class="form-control @error('project_name') is-invalid @enderror"
                                   placeholder="Contoh: Sistem Manajemen Perpustakaan"
                                   required>
                            @error('project_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Deskripsikan proyek kamu secara singkat..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tech_stack" class="form-label fw-semibold">Tech Stack</label>
                            <input type="text" name="tech_stack" id="tech_stack"
                                   value="{{ old('tech_stack') }}"
                                   class="form-control @error('tech_stack') is-invalid @enderror"
                                   placeholder="Contoh: Laravel, React, MySQL"
                                   required>
                            @error('tech_stack')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="github_link" class="form-label fw-semibold">
                                Link GitHub <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <input type="url" name="github_link" id="github_link"
                                   value="{{ old('github_link') }}"
                                   class="form-control @error('github_link') is-invalid @enderror"
                                   placeholder="https://github.com/username/repo">
                            @error('github_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Simpan Proyek
                            </button>
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
