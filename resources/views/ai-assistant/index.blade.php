<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Assistant — StudentHub AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/marked@12.0.0/marked.min.js"></script>

    <style>
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { margin: 0; background: #f5f7fb; display: flex; height: 100vh; overflow: hidden; }

        /* ── App sidebar (original) ── */
        .app-sidebar {
            width: 250px;
            background: #212529;
            color: #fff;
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            flex-shrink: 0;
        }
        .app-sidebar .brand {
            padding: 20px 16px 12px;
            font-size: 1.1rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .app-sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: 10px 16px;
            border-radius: 8px;
            margin: 2px 8px;
            font-size: .88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all .2s;
        }
        .app-sidebar .nav-link:hover,
        .app-sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        .app-sidebar .nav-section { padding: 6px 16px 2px; font-size: .7rem; color: rgba(255,255,255,.35); text-transform: uppercase; letter-spacing: .8px; margin-top: 4px; }

        /* ── Chat sessions sidebar ── */
        .chat-sidebar {
            width: 240px;
            background: #fff;
            border-right: 1px solid #e9ecef;
            height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 250px;
            top: 0;
            z-index: 99;
        }
        .chat-sidebar-header {
            padding: 16px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-new-chat {
            flex: 1;
            background: #6c5ce7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: .83rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background .2s;
        }
        .btn-new-chat:hover { background: #5a4bd1; color: #fff; }
        .session-list { flex: 1; overflow-y: auto; padding: 8px; }
        .session-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 10px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            color: #374151;
            font-size: .82rem;
            margin-bottom: 2px;
            transition: background .15s;
            border: 1px solid transparent;
        }
        .session-item:hover { background: #f3f4f6; color: #374151; }
        .session-item.active { background: #f0eeff; border-color: #d4ccff; color: #5b21b6; }
        .session-title { flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .session-delete {
            opacity: 0;
            background: none;
            border: none;
            color: #ef4444;
            font-size: .8rem;
            padding: 2px 4px;
            border-radius: 4px;
            cursor: pointer;
            transition: opacity .15s;
            flex-shrink: 0;
        }
        .session-item:hover .session-delete { opacity: 1; }
        .session-empty { text-align: center; color: #9ca3af; font-size: .82rem; padding: 24px 16px; }

        /* ── Main chat area ── */
        .chat-main {
            margin-left: 490px; /* 250 app-sidebar + 240 chat-sidebar */
            height: 100vh;
            display: flex;
            flex-direction: column;
            flex: 1;
            background: #f8f9ff;
        }

        /* Top bar */
        .chat-topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 60px;
        }
        .chat-topbar .session-name { font-weight: 600; font-size: .95rem; color: #1f2937; flex: 1; }
        .back-to-app { color: #6b7280; text-decoration: none; font-size: .82rem; display: flex; align-items: center; gap: 4px; }
        .back-to-app:hover { color: #374151; }

        /* Messages area */
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Empty state */
        .chat-empty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
        .chat-empty .empty-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #6c5ce7, #a78bfa);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            margin: 0 auto 20px;
        }
        .chat-empty h4 { font-weight: 700; color: #1f2937; margin-bottom: 8px; }
        .chat-empty p { font-size: .9rem; max-width: 360px; }
        .suggestion-chips { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-top: 20px; }
        .chip {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: .8rem;
            color: #374151;
            cursor: pointer;
            transition: all .2s;
        }
        .chip:hover { background: #f0eeff; border-color: #c4b5fd; color: #6c5ce7; }

        /* Message bubbles */
        .msg { display: flex; gap: 12px; max-width: 820px; width: 100%; }
        .msg.user { flex-direction: row-reverse; align-self: flex-end; }
        .msg.assistant { align-self: flex-start; }

        .msg-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .msg.user .msg-avatar    { background: #6c5ce7; color: #fff; }
        .msg.assistant .msg-avatar { background: linear-gradient(135deg, #10b981, #06d6a0); color: #fff; }

        .msg-bubble {
            border-radius: 18px;
            padding: 12px 16px;
            font-size: .88rem;
            line-height: 1.65;
            max-width: calc(100% - 50px);
        }
        .msg.user .msg-bubble {
            background: #6c5ce7;
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .msg.assistant .msg-bubble {
            background: #fff;
            color: #1f2937;
            border: 1px solid #e9ecef;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        /* Markdown in assistant bubble */
        .msg-bubble h1,.msg-bubble h2,.msg-bubble h3,.msg-bubble h4 { font-weight: 700; margin: .6rem 0 .3rem; font-size: 1em; }
        .msg-bubble p { margin-bottom: .5rem; }
        .msg-bubble p:last-child { margin-bottom: 0; }
        .msg-bubble pre { background: #1e1e2e; border-radius: 8px; padding: 12px; overflow-x: auto; margin: .5rem 0; }
        .msg-bubble code { font-family: 'Courier New', monospace; font-size: .82em; }
        .msg-bubble pre code { color: #e2e8f0; background: none; padding: 0; }
        .msg-bubble :not(pre) > code { background: #f3f4f6; color: #be185d; padding: 2px 6px; border-radius: 4px; }
        .msg-bubble ul,.msg-bubble ol { padding-left: 1.4rem; margin: .3rem 0; }
        .msg-bubble li { margin-bottom: .2rem; }
        .msg-bubble strong { font-weight: 600; }
        .msg.user .msg-bubble code { background: rgba(255,255,255,.2); color: #fff; }

        /* Typing indicator */
        .typing-dots { display: flex; gap: 4px; align-items: center; padding: 4px 0; }
        .typing-dots span {
            width: 7px; height: 7px;
            background: #9ca3af;
            border-radius: 50%;
            animation: bounce 1.2s infinite;
        }
        .typing-dots span:nth-child(2) { animation-delay: .2s; }
        .typing-dots span:nth-child(3) { animation-delay: .4s; }
        @keyframes bounce { 0%,80%,100% { transform: scale(.8); opacity:.5; } 40% { transform: scale(1.1); opacity:1; } }

        /* Input area */
        .chat-input-area {
            background: #fff;
            border-top: 1px solid #e9ecef;
            padding: 16px 24px 20px;
        }
        .input-box {
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 16px;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            padding: 10px 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-box:focus-within {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108,92,231,.1);
        }
        .input-box textarea {
            flex: 1;
            border: none;
            background: transparent;
            resize: none;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: .9rem;
            color: #1f2937;
            max-height: 180px;
            min-height: 24px;
            line-height: 1.5;
        }
        .btn-send {
            width: 38px; height: 38px;
            background: #6c5ce7;
            border: none;
            border-radius: 10px;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all .2s;
        }
        .btn-send:hover:not(:disabled) { background: #5a4bd1; transform: scale(1.05); }
        .btn-send:disabled { background: #d1d5db; cursor: not-allowed; }
        .input-hint { font-size: .72rem; color: #9ca3af; margin-top: 6px; text-align: center; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
    </style>
</head>
<body>

{{-- ═══ App Sidebar (original navigation) ═══ --}}
<div class="app-sidebar">
    <div class="brand">🎓 StudentHub AI</div>
    <div style="flex:1; overflow-y:auto; padding: 8px 0;">
        <div class="nav-section">Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a>
        <a href="{{ route('schedules.index') }}" class="nav-link"><i class="bi bi-calendar-week"></i> Jadwal Kuliah</a>
        <a href="{{ route('assignments.index') }}" class="nav-link"><i class="bi bi-journal-text"></i> Tugas</a>
        <a href="{{ route('files.index') }}" class="nav-link"><i class="bi bi-folder"></i> Repository File</a>
        <a href="{{ route('portfolio.index') }}" class="nav-link"><i class="bi bi-person-badge"></i> Portofolio</a>
        <a href="{{ route('chats.index') }}" class="nav-link active"><i class="bi bi-robot"></i> AI Assistant</a>
        <hr style="border-color:rgba(255,255,255,.1); margin: 8px 16px;">
        <form method="POST" action="{{ route('logout') }}" style="margin: 4px 8px;">
            @csrf
            <button type="submit" class="btn btn-danger w-100 btn-sm">Logout</button>
        </form>
    </div>
</div>

{{-- ═══ Chat Sessions Sidebar ═══ --}}
<div class="chat-sidebar">
    <div class="chat-sidebar-header">
        <form action="{{ route('chats.new') }}" method="POST" style="flex:1;">
            @csrf
            <button type="submit" class="btn-new-chat w-100">
                <i class="bi bi-plus-lg"></i> Chat Baru
            </button>
        </form>
    </div>
    <div class="session-list">
        @forelse($sessions as $session)
            <div class="session-item {{ isset($activeSession) && $activeSession->id === $session->id ? 'active' : '' }}"
                 onclick="window.location='{{ route('chats.show', $session) }}'">
                <i class="bi bi-chat-text" style="font-size:.8rem; flex-shrink:0;"></i>
                <span class="session-title" title="{{ $session->title }}">{{ $session->title }}</span>
                <form action="{{ route('chats.destroy', $session) }}" method="POST"
                      onsubmit="return confirm('Hapus sesi ini?')" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="session-delete" title="Hapus">
                        <i class="bi bi-trash3"></i>
                    </button>
                </form>
            </div>
        @empty
            <div class="session-empty">
                <i class="bi bi-chat-dots" style="font-size:1.6rem; display:block; margin-bottom:8px;"></i>
                Belum ada riwayat chat
            </div>
        @endforelse
    </div>
</div>

{{-- ═══ Main Chat Area ═══ --}}
<div class="chat-main">

    {{-- Top Bar --}}
    <div class="chat-topbar">
        <div class="session-name" id="sessionName">
            {{ isset($activeSession) ? $activeSession->title : 'AI Assistant' }}
        </div>
        <a href="{{ route('dashboard') }}" class="back-to-app">
            <i class="bi bi-grid"></i> Dashboard
        </a>
    </div>

    {{-- Messages / Empty State --}}
    <div class="messages-area" id="messagesArea">

        @if(!isset($activeSession))
            {{-- No session selected --}}
            <div class="chat-empty" id="emptyState">
                <div class="empty-icon"><i class="bi bi-stars"></i></div>
                <h4>Selamat datang di AI Assistant</h4>
                <p>Tanya apa saja — materi kuliah, programming, tips belajar, atau apapun yang kamu butuhkan.</p>
                <div class="suggestion-chips">
                    <div class="chip" onclick="useChip(this)">Jelaskan konsep OOP</div>
                    <div class="chip" onclick="useChip(this)">Cara kerja Laravel MVC</div>
                    <div class="chip" onclick="useChip(this)">Tips belajar efektif</div>
                    <div class="chip" onclick="useChip(this)">Contoh soal rekursi</div>
                    <div class="chip" onclick="useChip(this)">Perbedaan SQL JOIN</div>
                </div>
            </div>
        @elseif($messages->isEmpty())
            {{-- Session exists but no messages --}}
            <div class="chat-empty" id="emptyState">
                <div class="empty-icon"><i class="bi bi-robot"></i></div>
                <h4>Mulai percakapan baru</h4>
                <p>Ketik pertanyaanmu di bawah dan saya akan membantu sebaik mungkin.</p>
                <div class="suggestion-chips">
                    <div class="chip" onclick="useChip(this)">Jelaskan konsep OOP</div>
                    <div class="chip" onclick="useChip(this)">Cara kerja Laravel MVC</div>
                    <div class="chip" onclick="useChip(this)">Tips belajar efektif</div>
                    <div class="chip" onclick="useChip(this)">Contoh soal rekursi</div>
                </div>
            </div>
        @else
            {{-- Existing messages --}}
            @foreach($messages as $msg)
                <div class="msg {{ $msg->role }}">
                    <div class="msg-avatar">
                        @if($msg->role === 'user')
                            <i class="bi bi-person-fill"></i>
                        @else
                            <i class="bi bi-robot"></i>
                        @endif
                    </div>
                    <div class="msg-bubble {{ $msg->role === 'assistant' ? 'md-content' : '' }}"
                         @if($msg->role === 'assistant') data-markdown="{{ e($msg->content) }}" @endif>
                        @if($msg->role === 'user')
                            {{ $msg->content }}
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

    </div>

    {{-- Input Area --}}
    <div class="chat-input-area" id="inputArea"
         style="{{ !isset($activeSession) ? 'display:none;' : '' }}">
        <div class="input-box">
            <textarea id="messageInput"
                      placeholder="Ketik pesanmu... (Enter untuk kirim, Shift+Enter untuk baris baru)"
                      rows="1"
                      onInput="autoResize(this)"></textarea>
            <button class="btn-send" id="sendBtn" onclick="sendMessage()" title="Kirim">
                <i class="bi bi-send-fill" style="font-size:.9rem;"></i>
            </button>
        </div>
        <div class="input-hint">Powered by Google Gemini 2.5 Flash &mdash; jawaban AI bisa salah, selalu verifikasi informasi penting.</div>
    </div>

    {{-- If no session: show start button --}}
    @if(!isset($activeSession))
    <div class="chat-input-area">
        <div style="text-align:center;">
            <form action="{{ route('chats.new') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-plus-lg me-2"></i> Mulai Chat Baru
                </button>
            </form>
        </div>
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ─── Config ───────────────────────────────────────────────
@isset($activeSession)
const SESSION_ID = {{ $activeSession->id }};
const MESSAGE_URL = '{{ route('chats.message', $activeSession) }}';
@else
const SESSION_ID = null;
const MESSAGE_URL = null;
@endisset
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// ─── Render existing markdown on load ─────────────────────
document.addEventListener('DOMContentLoaded', () => {
    marked.setOptions({ breaks: true, gfm: true });
    document.querySelectorAll('.md-content[data-markdown]').forEach(el => {
        el.innerHTML = marked.parse(el.getAttribute('data-markdown'));
    });
    scrollBottom();
});

// ─── Auto-resize textarea ─────────────────────────────────
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 180) + 'px';
}

// ─── Enter key handling ───────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('messageInput');
    if (!input) return;
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    input.focus();
});

// ─── Suggestion chips ─────────────────────────────────────
function useChip(el) {
    if (!SESSION_ID) {
        // No session yet — create one first via form submit
        document.querySelector('form[action="{{ route('chats.new') }}"]').submit();
        return;
    }
    const input = document.getElementById('messageInput');
    input.value = el.textContent;
    autoResize(input);
    sendMessage();
}

// ─── Send message ─────────────────────────────────────────
async function sendMessage() {
    if (!SESSION_ID) return;
    const input = document.getElementById('messageInput');
    const text = input.value.trim();
    if (!text) return;

    // Clear input
    input.value = '';
    input.style.height = 'auto';

    // Hide empty state if visible
    const emptyState = document.getElementById('emptyState');
    if (emptyState) emptyState.style.display = 'none';

    // Show input area (in case it was hidden)
    document.getElementById('inputArea').style.display = '';

    // Append user message
    appendMessage('user', text);

    // Disable send
    const btn = document.getElementById('sendBtn');
    btn.disabled = true;

    // Append typing indicator
    const typingId = appendTyping();

    try {
        const res = await fetch(MESSAGE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message: text }),
        });

        const data = await res.json();

        // Remove typing indicator
        removeTyping(typingId);

        if (data.answer) {
            appendMessage('assistant', data.answer);
            // Update sidebar session title
            if (data.session_title) {
                updateSessionTitle(data.session_title);
            }
        } else {
            appendMessage('assistant', '❌ Terjadi kesalahan. Silakan coba lagi.');
        }
    } catch (err) {
        removeTyping(typingId);
        appendMessage('assistant', '❌ Gagal terhubung. Periksa koneksi internetmu.');
        console.error(err);
    }

    btn.disabled = false;
    input.focus();
}

// ─── Append message bubble ────────────────────────────────
function appendMessage(role, content) {
    const area = document.getElementById('messagesArea');

    const wrapper = document.createElement('div');
    wrapper.className = 'msg ' + role;

    const avatar = document.createElement('div');
    avatar.className = 'msg-avatar';
    avatar.innerHTML = role === 'user'
        ? '<i class="bi bi-person-fill"></i>'
        : '<i class="bi bi-robot"></i>';

    const bubble = document.createElement('div');
    bubble.className = 'msg-bubble';

    if (role === 'assistant') {
        bubble.innerHTML = marked.parse(content);
    } else {
        bubble.textContent = content;
    }

    wrapper.appendChild(avatar);
    wrapper.appendChild(bubble);
    area.appendChild(wrapper);
    scrollBottom();
}

// ─── Typing indicator ─────────────────────────────────────
function appendTyping() {
    const area = document.getElementById('messagesArea');
    const id = 'typing-' + Date.now();

    const wrapper = document.createElement('div');
    wrapper.className = 'msg assistant';
    wrapper.id = id;
    wrapper.innerHTML = `
        <div class="msg-avatar"><i class="bi bi-robot"></i></div>
        <div class="msg-bubble">
            <div class="typing-dots">
                <span></span><span></span><span></span>
            </div>
        </div>`;
    area.appendChild(wrapper);
    scrollBottom();
    return id;
}

function removeTyping(id) {
    const el = document.getElementById(id);
    if (el) el.remove();
}

// ─── Scroll to bottom ─────────────────────────────────────
function scrollBottom() {
    const area = document.getElementById('messagesArea');
    area.scrollTop = area.scrollHeight;
}

// ─── Update session title in sidebar ─────────────────────
function updateSessionTitle(title) {
    document.getElementById('sessionName').textContent = title;
    // Update active session item title in sidebar
    const activeItem = document.querySelector('.session-item.active .session-title');
    if (activeItem) activeItem.textContent = title;
}
</script>
</body>
</html>
