@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-chat-square-text"></i> Detail Percakapan</h2>
        <a href="{{ route('chats.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Question --}}
            <div class="d-flex gap-3 mb-3">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white flex-shrink-0"
                     style="width:40px;height:40px;font-size:1.1rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="bg-light rounded p-3 flex-grow-1">
                    <div class="fw-semibold small text-muted mb-1">Pertanyaan kamu</div>
                    <p class="mb-0">{{ $chat->question }}</p>
                </div>
            </div>

            {{-- AI Answer --}}
            <div class="d-flex gap-3 mb-4">
                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white flex-shrink-0"
                     style="width:40px;height:40px;font-size:1.1rem;">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="card flex-grow-1 border-success border-opacity-25">
                    <div class="card-header bg-success bg-opacity-10 border-0 py-2 px-3">
                        <span class="fw-semibold small text-success"><i class="bi bi-stars"></i> Jawaban AI</span>
                    </div>
                    <div class="card-body">
                        <div class="markdown-body" data-markdown="{{ e($chat->answer) }}"></div>
                    </div>
                </div>
            </div>

            {{-- Metadata & Actions --}}
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">
                        <i class="bi bi-clock"></i> {{ $chat->created_at->format('d M Y H:i') }}
                    </span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('chats.edit', $chat) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit Pertanyaan
                        </a>
                        <form action="{{ route('chats.destroy', $chat) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus percakapan ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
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
