@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-chat-left-text"></i> Tanya AI Assistant</h2>
        <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">

                    <div class="alert alert-info d-flex gap-2 align-items-start mb-4">
                        <i class="bi bi-lightbulb-fill mt-1"></i>
                        <div>
                            <div class="fw-semibold mb-1">Contoh pertanyaan:</div>
                            <ul class="mb-0 small ps-3">
                                <li>Jelaskan konsep OOP dengan bahasa mudah</li>
                                <li>Buatkan soal tentang rekursi beserta jawabannya</li>
                                <li>Jelaskan perbedaan SQL JOIN dan cara penggunaannya</li>
                                <li>Ringkas teks berikut: [paste teks kamu di sini]</li>
                            </ul>
                        </div>
                    </div>

                    <form action="{{ route('chats.store') }}" method="POST" id="chatForm">
                        @csrf

                        <div class="mb-4">
                            <label for="question" class="form-label fw-semibold">
                                <i class="bi bi-question-circle"></i> Pertanyaan kamu
                            </label>
                            <textarea name="question" id="question" rows="6"
                                      placeholder="Tulis pertanyaan kamu di sini..."
                                      class="form-control @error('question') is-invalid @enderror"
                                      required>{{ old('question') }}</textarea>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-send-fill"></i> Kirim ke AI
                            </button>
                            <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>

                        {{-- Loading indicator --}}
                        <div id="loadingMsg" class="mt-3 text-muted small d-none">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            AI sedang menjawab pertanyaanmu, mohon tunggu...
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.getElementById('chatForm').addEventListener('submit', function () {
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
        document.getElementById('loadingMsg').classList.remove('d-none');
    });
</script>
@endsection
