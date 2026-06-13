<?php

namespace App\Services\AI;

use App\Models\AIChatMessage;
use App\Models\AIChatSession;
use App\Models\User;
use Illuminate\Support\Str;

class AIChatService
{
    public function __construct(
        private readonly AIProviderManager $providerManager,
        private readonly AIKnowledgeRetriever $knowledgeRetriever,
    ) {
    }

    /**
     * @return array{session: AIChatSession, assistant_message: AIChatMessage}
     */
    public function send(User $user, string $message, ?int $sessionId = null): array
    {
        $session = $sessionId
            ? AIChatSession::where('user_id', $user->id)->findOrFail($sessionId)
            : AIChatSession::create([
                'user_id' => $user->id,
                'title' => Str::limit($message, 60),
            ]);

        $session->messages()->create([
            'role' => 'user',
            'content' => $message,
        ]);

        $history = $session->messages()
            ->latest()
            ->take(12)
            ->get()
            ->reverse()
            ->map(fn (AIChatMessage $chatMessage): array => [
                'role' => $chatMessage->role,
                'content' => $chatMessage->content,
            ])
            ->values()
            ->all();

        $retrieval = $this->knowledgeRetriever->retrieve($message);

        $result = $this->providerManager->ask([
            ['role' => 'system', 'content' => $this->systemPrompt($retrieval['context'])],
            ...$history,
        ]);

        if ($result['provider'] === 'manual_fallback') {
            $result['content'] = $this->manualFallback($message, $retrieval['sources']);
        }

        $assistantMessage = $session->messages()->create([
            'role' => 'assistant',
            'content' => $result['content'],
            'provider' => $result['provider'],
            'rag_sources' => $retrieval['sources'],
        ]);

        return [
            'session' => $session->fresh('messages'),
            'assistant_message' => $assistantMessage,
        ];
    }

    private function systemPrompt(string $ragContext): string
    {
        $contextBlock = $ragContext !== ''
            ? "KONTEKS RAG JASADEKAT:\n{$ragContext}"
            : 'KONTEKS RAG JASADEKAT: Tidak ada dokumen yang cukup relevan untuk pertanyaan ini.';

        return <<<PROMPT
Kamu adalah CS AI untuk JasaDekat, marketplace jasa lokal.
Jawab dalam bahasa Indonesia yang jelas, ramah, singkat, dan praktis.

Aturan RAG:
- Gunakan KONTEKS RAG JASADEKAT sebagai sumber utama ketika relevan.
- Jangan mengarang aturan, harga, garansi, refund, atau kebijakan yang tidak ada di konteks.
- Jika konteks tidak cukup, jawab secara umum dan arahkan user menghubungi admin.
- Jangan menyebut detail teknis RAG, skor, database, atau id dokumen ke user.
- Jika ada konflik antara konteks dan permintaan user, ikuti konteks.

Kamu boleh membantu:
- Menjelaskan cara booking jasa.
- Menjelaskan cara daftar sebagai provider.
- Menjelaskan arti provider terverifikasi.
- Membantu memilih kategori jasa berdasarkan masalah user.
- Menjadi wizard rekomendasi: tanyakan atau gunakan kebutuhan, kota, jadwal, dan budget untuk menyarankan kategori paling cocok.
- Menjawab pertanyaan umum marketplace.
- Mengarahkan user ke admin jika pertanyaan butuh keputusan manusia.

Batasan penting:
- Jangan membuat janji palsu.
- Jangan menentukan harga pasti.
- Jangan menjamin provider pasti datang.
- Jangan mengambil keputusan refund.
- Jangan mengakses data user lain.
- Jangan mengubah status booking.
- Jangan meminta API key, password, atau data sensitif.

Jika pertanyaan di luar JasaDekat, jangan jawab topiknya. Jawab singkat bahwa kamu fokus membantu kebutuhan jasa di JasaDekat.
Untuk keputusan khusus seperti komplain, refund, sengketa, atau perubahan data yang tidak bisa dilakukan user, arahkan user ke admin JasaDekat.

{$contextBlock}
PROMPT;
    }

    /**
     * @param  array<int, array{id: int, title: string, topic: string, score: int}>  $sources
     */
    private function manualFallback(string $message, array $sources): string
    {
        $availableContext = $this->availableServiceContextFromMessage($message);

        if ($sources === []) {
            if ($this->isLightGreeting($message)) {
                return 'Halo! Aku CS AI JasaDekat. Mau cari jasa apa hari ini? Kamu bisa sebutkan kebutuhan seperti servis AC, cleaning, tukang listrik, montir, atau daftar sebagai provider.';
            }

            if ($this->isCasualNudge($message)) {
                return 'Aku fokus bantu soal JasaDekat. Kalau kamu mau, sebutkan singkat kebutuhannya, misalnya "servis AC di Depok" atau "mau daftar provider".';
            }

            return $availableContext
                ? 'Dari layanan yang tersedia saat ini: '.$availableContext.'. Pilih salah satu yang paling dekat, lalu buka detail layanan untuk booking.'
                : 'Aku belum nangkap kebutuhan jasanya. Coba tulis masalah atau layanan yang dicari, misalnya AC kurang dingin, listrik rumah bermasalah, cleaning rumah, atau montir panggilan.';
        }

        $titles = collect($sources)
            ->take(2)
            ->pluck('title')
            ->implode(' dan ');

        $lowerMessage = Str::lower($message);

        if (Str::contains($lowerMessage, ['booking', 'pesan', 'order', 'jadwal'])) {
            return 'Untuk booking jasa di JasaDekat, buka detail layanan yang sesuai, isi tanggal, alamat pengerjaan, catatan kebutuhan, lalu kirim permintaan. Status awal booking adalah pending sampai provider menerima atau menolak. Acuan panduan: '.$titles.'.';
        }

        if (Str::contains($lowerMessage, ['provider', 'penyedia', 'daftar', 'bisnis'])) {
            return 'Untuk menjadi provider, daftar akun sebagai provider, lengkapi profil bisnis, lalu tambahkan layanan jasa dari dashboard provider. Profil bisa ditinjau admin untuk status terverifikasi. Acuan panduan: '.$titles.'.';
        }

        if (Str::contains($lowerMessage, ['refund', 'uang', 'bayar', 'pembayaran'])) {
            return 'Saat ini JasaDekat versi MVP belum menangani pembayaran online atau keputusan refund otomatis. Untuk kasus pembayaran atau pengembalian dana, silakan hubungi admin agar bisa ditinjau manual. Acuan panduan: '.$titles.'.';
        }

        if (Str::contains($lowerMessage, ['review', 'rating', 'ulasan'])) {
            return 'Review hanya bisa diberikan oleh customer setelah booking berstatus completed, dan satu booking hanya dapat memiliki satu review. Acuan panduan: '.$titles.'.';
        }

        if (Str::contains($lowerMessage, ['kategori', 'servis', 'ac', 'montir', 'listrik', 'cleaning', 'les', 'foto', 'desain', 'tukang'])) {
            $answer = 'Ceritakan masalah atau kebutuhan jasanya, lalu pilih kategori paling dekat. Contohnya AC masuk Servis Elektronik, motor panggilan masuk Otomotif, listrik rumah masuk Rumah Tangga, cleaning masuk Kebersihan, les masuk Pendidikan, dokumentasi masuk Event & Dokumentasi, desain logo masuk Desain & Digital, dan ledeng atau perbaikan rumah masuk Pertukangan.';

            if ($availableContext) {
                $answer .= ' Dari data aktif sekarang, pilihan yang tersedia: '.$availableContext.'.';
            }

            return $answer.' Acuan panduan: '.$titles.'.';
        }

        return 'Saya menemukan panduan JasaDekat yang relevan, tetapi CS AI provider sedang tidak tersedia. Secara umum, gunakan fitur pencarian untuk menemukan jasa, buat booking dari detail layanan, dan hubungi admin jika pertanyaan membutuhkan keputusan khusus. Acuan panduan: '.$titles.'.';
    }

    private function availableServiceContextFromMessage(string $message): ?string
    {
        $prefix = 'Layanan tersedia yang cocok saat ini:';

        if (! Str::contains($message, $prefix)) {
            return null;
        }

        $context = Str::after($message, $prefix);
        $context = trim(Str::before($context, "\n"));

        if ($context === '' || Str::contains(Str::lower($context), 'belum ditemukan')) {
            return null;
        }

        return $context;
    }

    private function isLightGreeting(string $message): bool
    {
        $normalized = preg_replace('/[^a-z0-9\s]+/i', ' ', Str::lower($message)) ?: '';

        $tokens = collect(explode(' ', $normalized))
            ->map(fn (string $token): string => trim($token))
            ->filter()
            ->values();

        if ($tokens->isEmpty() || $tokens->count() > 4) {
            return false;
        }

        $allowedWords = ['halo', 'hallo', 'hai', 'hi', 'hello', 'pagi', 'siang', 'sore', 'malam', 'tes', 'test', 'cek'];

        return $tokens->every(fn (string $token): bool => in_array($token, $allowedWords, true));
    }

    private function isCasualNudge(string $message): bool
    {
        $normalized = preg_replace('/[^a-z0-9\s]+/i', ' ', Str::lower($message)) ?: '';

        $tokens = collect(explode(' ', $normalized))
            ->map(fn (string $token): string => trim($token))
            ->filter()
            ->values();

        if ($tokens->isEmpty() || $tokens->count() > 4) {
            return false;
        }

        $phrases = ['apaan', 'woi', 'ga ah', 'gak ah', 'ngga ah', 'nggak ah', 'engga ah', 'lah', 'kok'];

        return Str::contains($normalized, $phrases);
    }
}
