@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Pertanyaan</h2>
        <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">

                    {{-- Show current AI answer for reference --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">
                            <i class="bi bi-robot"></i> Jawaban AI Saat Ini
                        </label>
                        <div class="border rounded p-3 bg-success bg-opacity-10 border-success border-opacity-25">
                            <div class="markdown-body" data-markdown="{{ e($chat->answer) }}"></div>
                        </div>
                        <div class="form-text">Mengubah pertanyaan akan menghasilkan jawaban AI yang baru.</div>
                    </div>

                    <form action="{{ route('chats.update', $chat) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="question" class="form-label fw-semibold">
                                <i class="bi bi-question-circle"></i> Pertanyaan Baru
                            </label>
                            <textarea name="question" id="question" rows="5"
                                      class="form-control @error('question') is-invalid @enderror"
                                      required>{{ old('question', $chat->question) }}</textarea>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-arrow-repeat"></i> Perbarui & Regenerasi Jawaban
                            </button>
                            <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>

                        <div id="loadingMsg" class="mt-3 text-muted small d-none">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            AI sedang memproses pertanyaan baru, mohon tunggu...
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/marked@12.0.0/marked.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        marked.setOptions({ breaks: true });
        document.querySelectorAll('.markdown-body[data-markdown]').forEach(function (el) {
            el.innerHTML = marked.parse(el.getAttribute('data-markdown'));
        });
    });

    document.getElementById('editForm').addEventListener('submit', function () {
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        document.getElementById('loadingMsg').classList.remove('d-none');
    });
</script>

<style>
    .markdown-body pre {
        background: #f4f4f4;
        border-radius: 6px;
        padding: 12px;
        overflow-x: auto;
    }
    .markdown-body code {
        background: #f4f4f4;
        padding: 2px 5px;
        border-radius: 4px;
        font-size: 0.88em;
    }
    .markdown-body pre code {
        background: none;
        padding: 0;
    }
    .markdown-body h1,.markdown-body h2,.markdown-body h3,.markdown-body h4 {
        margin-top: 0.75rem;
        margin-bottom: 0.4rem;
        font-weight: 600;
    }
    .markdown-body ul, .markdown-body ol {
        padding-left: 1.5rem;
    }
    .markdown-body p:last-child { margin-bottom: 0; }
</style>
@endsection
