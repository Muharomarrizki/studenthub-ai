@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-file-earmark-text"></i> Detail File</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('files.edit', $fileRepository) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('files.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">{{ $fileRepository->title }}</h4>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted fw-semibold" style="width:140px;">Kategori</td>
                            <td>
                                <span class="badge bg-secondary">{{ $fileRepository->category }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Semester</td>
                            <td>{{ $fileRepository->semester }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Ukuran File</td>
                            <td>
                                @php
                                    $filePath = storage_path('app/public/' . $fileRepository->file_path);
                                    $size = file_exists($filePath) ? round(filesize($filePath) / 1024, 2) . ' KB' : 'N/A';
                                @endphp
                                {{ $size }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Diupload</td>
                            <td>{{ $fileRepository->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ asset('storage/' . $fileRepository->file_path) }}" download
                       class="btn btn-success">
                        <i class="bi bi-download"></i> Download
                    </a>
                    <a href="{{ route('files.edit', $fileRepository) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('files.destroy', $fileRepository) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Hapus file ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
