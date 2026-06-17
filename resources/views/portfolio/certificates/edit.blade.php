@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">✏️ Edit Sertifikat</h2>
        <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Nama Sertifikat</label>
                            <input type="text" name="title" id="title"
                                   value="{{ old('title', $certificate->title) }}"
                                   class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="issuer" class="form-label fw-semibold">Penerbit / Institusi</label>
                            <input type="text" name="issuer" id="issuer"
                                   value="{{ old('issuer', $certificate->issuer) }}"
                                   class="form-control @error('issuer') is-invalid @enderror" required>
                            @error('issuer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="issue_date" class="form-label fw-semibold">Tanggal Terbit</label>
                            <input type="date" name="issue_date" id="issue_date"
                                   value="{{ old('issue_date', $certificate->issue_date->format('Y-m-d')) }}"
                                   class="form-control @error('issue_date') is-invalid @enderror" required>
                            @error('issue_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="file" class="form-label fw-semibold">File Sertifikat Baru <span class="text-muted">(Opsional)</span></label>
                            <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png"
                                   class="form-control @error('file') is-invalid @enderror">
                            @if($certificate->file_path)
                                <div class="form-text">
                                    <i class="bi bi-file-earmark"></i>
                                    File saat ini: <strong>{{ basename($certificate->file_path) }}</strong>
                                </div>
                            @endif
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Perbarui
                            </button>
                            <a href="{{ route('certificates.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
