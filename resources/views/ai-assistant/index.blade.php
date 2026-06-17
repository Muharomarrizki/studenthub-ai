@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-robot"></i> AI Assistant</h2>
        <a href="{{ route('chats.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Pertanyaan Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($chats->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-chat-dots text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada pertanyaan</h5>
                <p class="text-muted small">Tanya AI tentang materi kuliah, programming, tips belajar, dan lainnya.</p>
                <a href="{{ route('chats.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg"></i> Mulai Bertanya
                </a>
            </div>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($chats as $chat)
                <div class="card">
                    <div class="card-body">
                        {{-- Question --}}
                        <div class="d-flex gap-3 mb-3">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                 style="width:36px;height:36px;font-size:1rem;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="bg-light rounded p-3 flex-grow-1">
                                <div class="fw-semibold small text-muted mb-1">Pertanyaan</div>
                                <p class="mb-0">{{ $chat->question }}</p>
                            </div>
                        </div>

                        {{-- Answer --}}
                        <div class="d-flex gap-3 mb-3">
                            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                 style="width:36px;height:36px;font-size:1rem;">
                                <i class="bi bi-robot"></i>
                            </div>
                            <div class="border border-success border-opacity-25 bg-success bg-opacity-10 rounded p-3 flex-grow-1">
                                <div class="fw-semibold small text-muted mb-2">Jawaban AI</div>
                                <div class="markdown-body" data-markdown="{{ e($chat->answer) }}"></div>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="text-muted small">
                                <i class="bi bi-clock"></i> {{ $chat->created_at->format('d M Y H:i') }}
                            </span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('chats.edit', $chat) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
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
            @endforeach
        </div>
    @endif

</div>

{{-- marked.js for Markdown rendering --}}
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
