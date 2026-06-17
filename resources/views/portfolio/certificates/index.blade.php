@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">🏆 Sertifikat</h2>
        <a href="{{ route('certificates.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Sertifikat
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($certificates->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-award text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada sertifikat</h5>
                <a href="{{ route('certificates.create') }}" class="btn btn-primary mt-2">+ Tambah Sertifikat</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($certificates as $cert)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">{{ $cert->title }}</h5>
                            <p class="text-muted small"><i class="bi bi-building"></i> {{ $cert->issuer }}</p>
                            <p class="text-muted small"><i class="bi bi-calendar"></i> {{ $cert->issue_date->format('d M Y') }}</p>
                        </div>
                        <div class="card-footer bg-transparent d-flex gap-2 flex-wrap">
                            @if($cert->file_path)
                                <a href="{{ asset('storage/' . $cert->file_path) }}" download
                                   class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            @endif
                            <a href="{{ route('certificates.edit', $cert) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('certificates.destroy', $cert) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                        onclick="return confirm('Hapus sertifikat ini?')">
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
