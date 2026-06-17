@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📁 Repository File</h2>
        <a href="{{ route('files.create') }}" class="btn btn-primary">
            <i class="bi bi-cloud-upload"></i> Upload File
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($files->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-folder-x text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada file</h5>
                <p class="text-muted">Mulai dengan mengupload file pertama Anda.</p>
                <a href="{{ route('files.create') }}" class="btn btn-primary mt-2">+ Upload File</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($files as $file)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-file-earmark-pdf text-danger fs-2 me-3"></i>
                                <div>
                                    <h6 class="card-title fw-semibold mb-0">{{ $file->title }}</h6>
                                    <small class="text-muted">{{ $file->category }} · Semester {{ $file->semester }}</small>
                                </div>
                            </div>
                            <p class="text-muted small">
                                <i class="bi bi-calendar"></i>
                                Diupload: {{ $file->created_at->format('d M Y') }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent d-flex gap-2">
                            <a href="{{ asset('storage/' . $file->file_path) }}" download
                               class="btn btn-sm btn-outline-success flex-fill">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <a href="{{ route('files.edit', $file) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('files.destroy', $file) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                        onclick="return confirm('Hapus file ini?')">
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
