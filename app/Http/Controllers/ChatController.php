<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chats = Chat::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('ai-assistant.index', compact('chats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ai-assistant.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        // TODO: Integrasikan dengan AI API (OpenAI, Gemini, etc)
        $answer = $this->getAIResponse($request->question);

        Chat::create([
            'user_id' => Auth::id(),
            'question' => $request->question,
            'answer' => $answer,
        ]);

        return redirect()->route('chats.index')->with('success', 'Pertanyaan berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chat $chat)
    {
        $this->authorize('view', $chat);
        return view('ai-assistant.show', compact('chat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chat $chat)
    {
        $this->authorize('update', $chat);
        return view('ai-assistant.edit', compact('chat'));
    }

    /**
     * Get AI response
     */
    private function getAIResponse($question)
    {
        $apiKey = env('GEMINI_API_KEY');

        if ($apiKey) {
            try {
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $question]
                            ]
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                        return $data['candidates'][0]['content']['parts'][0]['text'];
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gemini API Error: ' . $e->getMessage());
            }
        }

        // Intelligent Fallback Mock AI Generator
        $questionLower = strtolower($question);

        if (str_contains($questionLower, 'oop') || str_contains($questionLower, 'object oriented') || str_contains($questionLower, 'pemrograman berorientasi objek')) {
            return "### Konsep PBO/OOP (Object-Oriented Programming)\n\n" .
                   "OOP adalah paradigma pemrograman berdasarkan konsep \"objek\", yang dapat berisi data (properti) dan kode (method). Berikut 4 pilar utama OOP:\n\n" .
                   "1. **Encapsulation (Pengkapsulan)**: Menyembunyikan detail internal objek dan hanya menyediakan interface publik. Di PHP, ini dicapai menggunakan keyword `private`, `protected`, dan `public`.\n" .
                   "2. **Inheritance (Pewarisan)**: Mewariskan sifat (properti/method) dari kelas induk (parent) ke kelas anak (child) menggunakan keyword `extends`.\n" .
                   "3. **Polymorphism (Polimorfisme)**: Kemampuan objek yang berbeda untuk merespons method dengan nama yang sama dengan cara mereka masing-masing.\n" .
                   "4. **Abstraction (Abstraksi)**: Menyembunyikan detail implementasi yang rumit dan hanya menampilkan fungsi penting menggunakan kelas/method `abstract` atau `interface`.\n\n" .
                   "**Contoh Kode PHP:**\n" .
                   "```php\n" .
                   "class Mahasiswa {\n" .
                   "    private \$nama; // Encapsulation\n\n" .
                   "    public function __construct(\$nama) {\n" .
                   "        \$this->nama = \$nama;\n" .
                   "    }\n\n" .
                   "    public function getNama() {\n" .
                   "        return \$this->nama;\n" .
                   "    }\n" .
                   "}\n" .
                   "```";
        }

        if (str_contains($questionLower, 'laravel')) {
            return "### Framework Laravel\n\n" .
                   "Laravel adalah framework PHP modern yang menggunakan arsitektur **MVC (Model-View-Controller)**. Fitur unggulannya meliputi:\n\n" .
                   "- **Eloquent ORM**: Pemetaan database ke kelas objek yang sangat intuitif.\n" .
                   "- **Blade Templating**: Engine template yang bersih dan cepat.\n" .
                   "- **Artisan CLI**: Tool command-line untuk migrasi, seed, generator kode, dll.\n" .
                   "- **Routing & Middleware**: Sistem penanganan request yang sangat fleksibel.\n\n" .
                   "**Tips Belajar Laravel:**\n" .
                   "1. Pahami struktur folder Laravel (khususnya `app/`, `routes/`, `resources/views/`).\n" .
                   "2. Selalu gunakan migrasi untuk membuat tabel baru agar database tetap terorganisir.\n" .
                   "3. Manfaatkan Form Requests untuk validasi input yang aman dan bersih.";
        }

        if (str_contains($questionLower, 'database') || str_contains($questionLower, 'sql') || str_contains($questionLower, 'relasi') || str_contains($questionLower, 'migration')) {
            return "### Manajemen Database & Relasi Eloquent\n\n" .
                   "Di Laravel, relasi antar tabel dikelola dengan mudah menggunakan Eloquent ORM. Berikut 3 tipe relasi dasar:\n\n" .
                   "1. **One-to-One (1:1)**: Contoh, 1 User memiliki 1 Profile.\n" .
                   "   - Model User: `return \$this->hasOne(Profile::class);`\n" .
                   "   - Model Profile: `return \$this->belongsTo(User::class);`\n" .
                   "2. **One-to-Many (1:N)**: Contoh, 1 User memiliki banyak Tugas (Assignments).\n" .
                   "   - Model User: `return \$this->hasMany(Assignment::class);`\n" .
                   "   - Model Assignment: `return \$this->belongsTo(User::class);`\n" .
                   "3. **Many-to-Many (N:M)**: Contoh, Mahasiswa mengambil banyak Mata Kuliah.\n" .
                   "   - Memerlukan tabel pivot (misal: `course_student`).\n" .
                   "   - Menggunakan method `belongsToMany(Course::class)`.\n\n" .
                   "*Catatan: Pastikan Anda menambahkan foreign key dengan constraint `.onDelete('cascade')` agar tidak menyisakan data yatim piatu di database.*";
        }

        if (str_contains($questionLower, 'tugas') || str_contains($questionLower, 'deadline') || str_contains($questionLower, 'tips') || str_contains($questionLower, 'belajar')) {
            return "### Tips Mengelola Tugas & Waktu Akademik\n\n" .
                   "Sebagai mahasiswa, manajemen waktu adalah kunci utama keberhasilan akademis Anda:\n\n" .
                   "1. **Prioritaskan Berdasarkan Deadline**: Kerjakan tugas yang mendekati deadline terlebih dahulu. Gunakan fitur sortir deadline di StudentHub AI.\n" .
                   "2. **Gunakan Metode Pomodoro**: Fokus belajar/coding selama 25 menit, lalu istirahat 5 menit. Ulangi 4 kali sebelum istirahat panjang.\n" .
                   "3. **Pecah Tugas Besar**: Jangan melihat tugas besar sebagai satu kesatuan yang menakutkan. Pecah menjadi tugas-tugas kecil (sub-tasks) yang bisa diselesaikan dalam 1-2 jam.\n" .
                   "4. **Manfaatkan Repository**: Simpan materi perkuliahan Anda di modul File Repository StudentHub AI agar mudah diakses saat belajar ujian.";
        }

        if (str_contains($questionLower, 'skripsi') || str_contains($questionLower, 'penelitian') || str_contains($questionLower, 'tugas akhir')) {
            return "### Panduan Memulai Penelitian / Skripsi\n\n" .
                   "Memulai skripsi bisa terasa menantang. Berikut langkah-langkah awalnya:\n\n" .
                   "1. **Tentukan Topik Terlebih Dahulu**: Pilih topik yang Anda sukai dan kuasai (misalnya Web Development, AI, Data Science).\n" .
                   "2. **Studi Literatur**: Cari minimal 10-15 jurnal referensi terkait topik Anda (bisa lewat Google Scholar atau Scopus).\n" .
                   "3. **Identifikasi Masalah (Gap Analysis)**: Cari tahu apa kelemahan dari sistem yang sudah ada dan bagaimana penelitian Anda akan memperbaikinya.\n" .
                   "4. **Buat Roadmap**: Jadwalkan kapan bab 1, 2, 3, dan pembuatan aplikasi/penelitian harus selesai secara bertahap.";
        }

        return "Halo! Saya adalah AI Assistant di StudentHub AI.\n\n" .
               "Saya siap membantu Anda menjawab pertanyaan seputar materi kuliah, tips akademik, programming (seperti Laravel, PHP, OOP), dan database.\n\n" .
               "**Anda bertanya:** \"{$question}\"\n\n" .
               "*(Catatan: Saat ini saya berjalan dalam Mode Simulasi Akademik karena `GEMINI_API_KEY` belum dikonfigurasi di file `.env`. Silakan konfigurasikan API Key Anda untuk mendapatkan jawaban real-time dari model Gemini 2.5).*";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chat $chat)
    {
        $this->authorize('update', $chat);

        $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        $answer = $this->getAIResponse($request->question);

        $chat->update([
            'question' => $request->question,
            'answer' => $answer,
        ]);

        return redirect()->route('chats.index')->with('success', 'Chat berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chat $chat)
    {
        $this->authorize('delete', $chat);

        $chat->delete();

        return redirect()->route('chats.index')->with('success', 'Chat berhasil dihapus!');
    }
}
