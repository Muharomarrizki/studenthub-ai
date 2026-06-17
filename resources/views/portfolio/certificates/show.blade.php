@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-award"></i> Detail Sertifikat</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('certificates.edit', $certificate) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('certificates.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">{{ $certificate->title }}</h4>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted fw-semibold" style="width:160px;">Penerbit</td>
                            <td>{{ $certificate->issuer }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Tanggal Terbit</td>
                            <td>{{ $certificate->issue_date->format('d M Y') }}</td>
                        </tr>
                        @if($certificate->file_path)
                        <tr>
                            <td class="text-muted fw-semibold">File</td>
                            <td>
                                <a href="{{ asset('storage/' . $certificate->file_path) }}" download
                                   class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-download"></i> Download Sertifikat
                                </a>
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ route('certificates.edit', $certificate) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('certificates.destroy', $certificate) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Hapus sertifikat ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
