@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">⭐ Tambah Skill</h2>
        <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('skills.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="skill_name" class="form-label fw-semibold">Nama Skill</label>
                            <input type="text" name="skill_name" id="skill_name" value="{{ old('skill_name') }}"
                                   placeholder="Contoh: PHP, JavaScript, Python..."
                                   class="form-control @error('skill_name') is-invalid @enderror" required>
                            @error('skill_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="level" class="form-label fw-semibold">Level</label>
                            <select name="level" id="level"
                                    class="form-select @error('level') is-invalid @enderror" required>
                                <option value="">-- Pilih Level --</option>
                                <option value="Beginner" {{ old('level') === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                                <option value="Intermediate" {{ old('level') === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                <option value="Advanced" {{ old('level') === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                                <option value="Expert" {{ old('level') === 'Expert' ? 'selected' : '' }}>Expert</option>
                            </select>
                            @error('level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                            <a href="{{ route('skills.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
