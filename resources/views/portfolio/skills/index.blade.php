@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">⭐ Skills</h2>
        <a href="{{ route('skills.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Skill
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($skills->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-star text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada skill</h5>
                <a href="{{ route('skills.create') }}" class="btn btn-primary mt-2">+ Tambah Skill</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($skills as $skill)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title fw-semibold">{{ $skill->skill_name }}</h5>
                                <span class="badge
                                    @if($skill->level === 'Beginner') bg-info
                                    @elseif($skill->level === 'Intermediate') bg-warning text-dark
                                    @elseif($skill->level === 'Advanced') bg-primary
                                    @else bg-success
                                    @endif">
                                    {{ $skill->level }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent d-flex gap-2">
                            <a href="{{ route('skills.edit', $skill) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('skills.destroy', $skill) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                        onclick="return confirm('Hapus skill ini?')">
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
