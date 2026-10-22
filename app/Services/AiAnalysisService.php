<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    public function generateGameFeedback($anak, $game, $sesi): string
    {
        $apiKey = env('OPENROUTER_API_KEY', env('AI_API_KEY'));
        $baseUrl = rtrim(env('AI_BASE_URL', 'https://openrouter.ai/api'), '/');
        $model = env('AI_MODEL', '~openai/gpt-latest');

        // Mencatat awal proses AI ke log Laravel.
        Log::info('=== MULAI OPENROUTER AI ANALYSIS ===');
        // Mencatat apakah API key berhasil terbaca tanpa menampilkan isi key.
        Log::info('OpenRouter API key terbaca: ' . ($apiKey ? 'YA' : 'TIDAK'));

        if (!$apiKey) {
            Log::warning('OpenRouter API key kosong. Menggunakan fallback message.');
            return $this->fallbackMessage($anak, $game, $sesi);
        }
        $prompt = "
Kamu adalah asisten pendamping aplikasi FocusPlay.

Tugas:
Buat catatan sederhana berdasarkan hasil permainan anak.
Jangan memberikan diagnosis ADHD.
Jangan menyebut anak pasti ADHD atau tidak ADHD.

Berikan:
1. Apresiasi untuk anak
2. Analisis singkat performa berdasarkan data game
3. Saran sederhana untuk orang tua
4. Saran apakah waktu bermain sebaiknya dinaikkan, diturunkan, atau dipertahankan

Gunakan bahasa Indonesia yang ramah, singkat, dan mudah dipahami.
Maksimal 2 paragraf.
Gunakan teks biasa tanpa format Markdown, tanda bintang, judul, atau bullet.

Data:
Nama anak: {$anak->nama}
Nama game: {$game->nama_game}
Durasi bermain: {$sesi->durasi} detik
Skor: {$sesi->skor}
Akurasi: {$sesi->akurasi}%
Fase akhir: {$sesi->fase}
Response time: {$sesi->response_time} detik
";

        try {
            Log::info('Mengirim request ke OpenRouter...');

            // Membuat request HTTP dan memasang API key 
            $response = Http::withToken($apiKey)
                // Menambahkan header tambahan yang dibutuhkan OpenRouter.
                ->withHeaders([
                    // Mengirim alamat aplikasi dari APP_URL, atau localhost jika APP_URL kosong.
                    'HTTP-Referer' => env('APP_URL', 'http://localhost'),
                    // Mengirim nama aplikasi dari APP_NAME, atau FocusPlay jika APP_NAME kosong.
                    'X-OpenRouter-Title' => env('APP_NAME', 'FocusPlay'),
                ])
                ->timeout(30)
                // Mengirim payload ke endpoint /v1/chat/completions.
                ->post($baseUrl . '/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    // Membatasi panjang output agar catatan tetap singkat.
                    'max_tokens' => 250,
                ]);

            Log::info('OpenRouter status: ' . $response->status());
            // Mencatat body response untuk membantu debugging jika ada masalah.
            Log::info('OpenRouter body: ' . $response->body());

            if (!$response->successful()) {
                Log::warning('OpenRouter gagal. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            $aiText = $response->json('choices.0.message.content');

            // Jika teks AI kosong atau tidak ditemukan.
            if (!$aiText) {
                Log::warning('Response OpenRouter berhasil, tapi teks AI kosong. Menggunakan fallback message.');
                return $this->fallbackMessage($anak, $game, $sesi);
            }

            $aiText = $this->sanitizeResponse($aiText);

            // Mencatat bahwa catatan AI berhasil dibuat.
            Log::info('OpenRouter berhasil membuat catatan.');
            // Mencatat isi pesan AI yang sudah dibersihkan.
            Log::info('OpenRouter message: ' . $aiText);
            // Mencatat akhir proses AI.
            Log::info('=== SELESAI OPENROUTER AI ANALYSIS ===');

            return $aiText;
        } catch (\Exception $e) {
            Log::error('OpenRouter exception: ' . $e->getMessage());
            Log::warning('Terjadi exception. Menggunakan fallback message.');

            // Mengembalikan pesan cadangan agar hasil game tetap bisa ditampilkan.
            return $this->fallbackMessage($anak, $game, $sesi);
        }
    }

    // Method private untuk membuat pesan cadangan jika AI gagal.
    private function fallbackMessage($anak, $game, $sesi): string
    {
        // Mencatat bahwa fallback message sedang dijalankan.
        Log::info('Fallback message dijalankan.');

        if ($sesi->akurasi >= 80) {
            $saranWaktu = 'Waktu bermain dapat dipertahankan atau dinaikkan sedikit pada sesi berikutnya.';
        } elseif ($sesi->akurasi >= 60) {
            $saranWaktu = 'Waktu bermain sebaiknya dipertahankan dulu agar anak tetap nyaman.';
        } else {
            $saranWaktu = 'Waktu bermain sebaiknya diturunkan sedikit agar anak tidak cepat lelah.';
        }

        // Menggabungkan pesan fallback 
        return "Hebat, {$anak->nama} sudah menyelesaikan permainan {$game->nama_game}. "
            . "Akurasi permainan adalah {$sesi->akurasi}%, dengan fase akhir {$sesi->fase}. "
            . "Pendamping dapat memberikan apresiasi dan menemani anak berlatih secara bertahap. "
            . $saranWaktu;
    }

    private function sanitizeResponse(string $text): string
    {
        // Menghapus tanda **
        return trim(str_replace('**', '', $text));
    }
}