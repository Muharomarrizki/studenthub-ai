@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📋 {{ $assignment->title }}</h2>
        <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h6 class="text-muted fw-semibold">Deskripsi</h6>
                        <p class="text-dark">{{ $assignment->description ?? '-' }}</p>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded p-3">
                                <small class="text-muted">Deadline</small>
                                <p class="fw-bold text-danger mb-0">{{ $assignment->deadline->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded p-3">
                                <small class="text-muted">Status</small>
                                <p class="fw-bold mb-0 {{ $assignment->status === 'Selesai' ? 'text-success' : 'text-warning' }}">
                                    {{ $assignment->status }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('assignments.destroy', $assignment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"
                                    onclick="return confirm('Hapus tugas ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                        <a href="{{ route('assignments.index') }}" class="btn btn-secondary ms-auto">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
