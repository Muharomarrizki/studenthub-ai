<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Main chat page — open the most recent session or empty state.
     */
    public function index()
    {
        $sessions = ChatSession::where('user_id', Auth::id())
            ->withCount('messages')
            ->orderBy('updated_at', 'desc')
            ->get();

        $activeSession = $sessions->first();
        $messages = $activeSession ? $activeSession->messages : collect();

        return view('ai-assistant.index', compact('sessions', 'activeSession', 'messages'));
    }

    /**
     * Open a specific session.
     */
    public function show(ChatSession $chatSession)
    {
        $this->authorize('view', $chatSession);

        $sessions = ChatSession::where('user_id', Auth::id())
            ->withCount('messages')
            ->orderBy('updated_at', 'desc')
            ->get();

        $messages = $chatSession->messages;

        return view('ai-assistant.index', compact('sessions', 'messages'))
            ->with('activeSession', $chatSession);
    }

    /**
     * Create a new empty session and redirect to it.
     */
    public function newSession()
    {
        $session = ChatSession::create([
            'user_id' => Auth::id(),
            'title'   => 'Chat Baru',
        ]);

        return redirect()->route('chats.show', $session);
    }

    /**
     * Send a message to a session — AJAX endpoint, returns JSON.
     */
    public function sendMessage(Request $request, ChatSession $chatSession)
    {
        $this->authorize('view', $chatSession);

        $request->validate(['message' => 'required|string|max:4000']);

        $userText = $request->input('message');

        // Save user message
        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'role'            => 'user',
            'content'         => $userText,
        ]);

        // Auto-set session title from first message
        if ($chatSession->messages()->count() === 1) {
            $title = mb_substr($userText, 0, 60);
            $chatSession->update(['title' => $title]);
        }

        // Build conversation history for context-aware replies
        $history = $chatSession->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'role'  => $m->role === 'user' ? 'user' : 'model',
                'parts' => [['text' => $m->content]],
            ])
            ->toArray();

        // Get AI response
        $aiText = $this->getAIResponse($history);

        // Save assistant message
        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'role'            => 'assistant',
            'content'         => $aiText,
        ]);

        // Touch session so it bubbles up in the list
        $chatSession->touch();

        return response()->json([
            'answer'        => $aiText,
            'session_title' => $chatSession->fresh()->title,
        ]);
    }

    /**
     * Delete a session and all its messages.
     */
    public function destroy(ChatSession $chatSession)
    {
        $this->authorize('delete', $chatSession);

        $chatSession->delete(); // cascades to messages

        return redirect()->route('chats.index')->with('success', 'Sesi chat berhasil dihapus.');
    }

    // ─────────────────────────────────────────────────────────
    //  Gemini API (same logic as before, now context-aware)
    // ─────────────────────────────────────────────────────────

    private function getAIResponse(array $history): string
    {
        $apiKey = env('GEMINI_API_KEY');

        if ($apiKey) {
            try {
                $response = Http::timeout(30)
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                        'contents' => $history,
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                        return $data['candidates'][0]['content']['parts'][0]['text'];
                    }
                }

                Log::error('Gemini API non-success: ' . $response->status() . ' ' . $response->body());
            } catch (\Exception $e) {
                Log::error('Gemini API Exception: ' . $e->getMessage());
            }
        }

        // ── Fallback mock responses ──
        $question = end($history)['parts'][0]['text'] ?? '';
        return $this->fallbackResponse($question);
    }

    private function fallbackResponse(string $question): string
    {
        $q = strtolower($question);

        if (str_contains($q, 'oop') || str_contains($q, 'object oriented') || str_contains($q, 'pemrograman berorientasi objek')) {
            return "### Konsep OOP (Object-Oriented Programming)\n\nOOP adalah paradigma pemrograman berdasarkan konsep **objek**. 4 pilar utama:\n\n1. **Encapsulation** — menyembunyikan detail internal\n2. **Inheritance** — mewarisi sifat dari kelas induk\n3. **Polymorphism** — objek berbeda merespons method yang sama\n4. **Abstraction** — menyembunyikan implementasi kompleks\n\n```php\nclass Mahasiswa {\n    private \$nama;\n    public function __construct(\$nama) {\n        \$this->nama = \$nama;\n    }\n    public function getNama() { return \$this->nama; }\n}\n```";
        }
        if (str_contains($q, 'laravel')) {
            return "### Framework Laravel\n\nLaravel adalah framework PHP modern dengan arsitektur **MVC**.\n\n- **Eloquent ORM** — query database intuitif\n- **Blade** — templating engine yang bersih\n- **Artisan** — CLI untuk generate kode & migrasi\n- **Middleware** — filter request masuk\n\n**Tips:** Selalu gunakan `php artisan migrate` saat menambah tabel baru.";
        }
        if (str_contains($q, 'database') || str_contains($q, 'sql') || str_contains($q, 'relasi')) {
            return "### Relasi Database di Laravel\n\n**One-to-One:** `hasOne` / `belongsTo`\n**One-to-Many:** `hasMany` / `belongsTo`\n**Many-to-Many:** `belongsToMany` (butuh tabel pivot)\n\nContoh:\n```php\n// User.php\npublic function posts() {\n    return \$this->hasMany(Post::class);\n}\n```";
        }
        if (str_contains($q, 'skripsi') || str_contains($q, 'tugas akhir')) {
            return "### Tips Skripsi / Tugas Akhir\n\n1. Pilih topik yang kamu kuasai dan minati\n2. Cari 10–15 jurnal referensi (Google Scholar / Scopus)\n3. Identifikasi gap dari penelitian sebelumnya\n4. Buat timeline bab per bab\n5. Konsultasi rutin dengan dosen pembimbing";
        }

        return "Halo! Saya **StudentHub AI Assistant**.\n\nSaya siap membantu dengan materi kuliah, programming, tips belajar, dan lainnya.\n\n> *(Mode offline — konfigurasikan `GEMINI_API_KEY` di `.env` untuk jawaban real-time dari Gemini 2.5)*";
    }
}
