@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📋 Tugas dan Deadline</h2>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Tugas
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($assignments->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-journal-x text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada tugas</h5>
                <p class="text-muted">Mulai dengan menambahkan tugas pertama Anda.</p>
                <a href="{{ route('assignments.create') }}" class="btn btn-primary mt-2">+ Tambah Tugas</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($assignments as $assignment)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-semibold">{{ $assignment->title }}</h5>
                                <span class="badge {{ $assignment->status === 'Pending' ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $assignment->status }}
                                </span>
                            </div>
                            <p class="card-text text-muted small">{{ $assignment->description }}</p>
                            <p class="text-danger small fw-semibold mt-2">
                                <i class="bi bi-calendar-event"></i>
                                Deadline: {{ $assignment->deadline->format('d M Y') }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent d-flex gap-2">
                            <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Hapus tugas ini?')">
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
